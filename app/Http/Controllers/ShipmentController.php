<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\User;
use App\Services\ShipmentService;
use App\Services\EtaService;
use App\Services\ExternalService;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    protected ShipmentService $shipmentService;
    protected EtaService $etaService;
    protected ExternalService $externalService;

    public function __construct(
        ShipmentService $shipmentService,
        EtaService $etaService,
        ExternalService $externalService
    ) {
        $this->shipmentService = $shipmentService;
        $this->etaService = $etaService;
        $this->externalService = $externalService;
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $search = $request->input('search');
        $status = $request->input('status');
        $carrierId = $request->input('carrier_id');
        $originId = $request->input('origin_id');
        $destinationId = $request->input('destination_id');
        $delayFilter = $request->input('delay_status');
        $departureFrom = $request->input('departure_from');
        $departureTo = $request->input('departure_to');
        $sortField = $request->input('sort_by', 'created_at');
        $sortDirection = $request->input('sort_dir', 'desc');

        $allowedSorts = ['created_at', 'expected_departure', 'expected_arrival', 'shipment_number', 'weight'];
        if (! in_array($sortField, $allowedSorts)) {
            $sortField = 'created_at';
        }
        if (! in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $query = Shipment::with(['carrier', 'origin', 'destination', 'customer'])
            ->when($user->isCustomer(), function ($q) use ($user) {
                // Strictly restrict query to logged in customer ID
                $q->where('customer_id', $user->id);
            })
            ->when($search, function ($q, $search) {
                // Grouped in a closure so customer_id restriction is never broken by OR conditions
                $q->where(function ($sub) use ($search) {
                    $sub->where('shipment_number', 'like', "%{$search}%")
                        ->orWhere('cargo_type', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($q, $status) {
                $q->where('current_status', $status);
            })
            ->when($carrierId, function ($q, $carrierId) {
                $q->where('carrier_id', $carrierId);
            })
            ->when($originId, function ($q, $originId) {
                $q->where('origin_id', $originId);
            })
            ->when($destinationId, function ($q, $destinationId) {
                $q->where('destination_id', $destinationId);
            })
            ->when($departureFrom, function ($q, $from) {
                $q->whereDate('expected_departure', '>=', $from);
            })
            ->when($departureTo, function ($q, $to) {
                $q->whereDate('expected_departure', '<=', $to);
            });

        if ($delayFilter === 'delayed') {
            $query->where('current_status', '!=', 'DELIVERED')
                ->whereNotNull('expected_arrival')
                ->where(function ($q) {
                    $q->where(function ($sub) {
                        $sub->whereNotNull('estimated_arrival')
                            ->whereColumn('estimated_arrival', '>', 'expected_arrival');
                    })->orWhere(function ($sub) {
                        $sub->whereNull('estimated_arrival')
                            ->where('expected_arrival', '<', now());
                    });
                });
        } elseif ($delayFilter === 'ontime') {
            $query->where(function ($q) {
                $q->where('current_status', 'DELIVERED')
                    ->orWhereNull('expected_arrival')
                    ->orWhere(function ($sub) {
                        $sub->whereNotNull('estimated_arrival')
                            ->whereColumn('estimated_arrival', '<=', 'expected_arrival');
                    })
                    ->orWhere(function ($sub) {
                        $sub->whereNull('estimated_arrival')
                            ->where('expected_arrival', '>=', now());
                    });
            });
        }

        $shipments = $query->orderBy($sortField, $sortDirection)->paginate(10)->withQueryString();
        $carriers = Carrier::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('shipments.index', compact(
            'shipments', 'search', 'status', 'carrierId', 'originId', 'destinationId',
            'delayFilter', 'departureFrom', 'departureTo', 'sortField', 'sortDirection',
            'carriers', 'locations'
        ));
    }

    public function create(Request $request)
    {
        $this->authorizeOperatorOrAdmin($request);

        $carriers = Carrier::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $customers = User::where('role', 'customer')->orderBy('name')->get();

        return view('shipments.create', compact('carriers', 'locations', 'customers'));
    }

    public function store(Request $request)
    {
        $this->authorizeOperatorOrAdmin($request);

        $validated = $request->validate([
            'customer_id' => 'required|exists:users,id',
            'carrier_id' => 'required|exists:carriers,id',
            'origin_id' => 'required|exists:locations,id',
            'destination_id' => 'required|exists:locations,id|different:origin_id',
            'cargo_type' => 'required|string|max:100',
            'weight' => 'nullable|numeric|min:0',
            'volume' => 'nullable|numeric|min:0',
            'expected_departure' => 'nullable|date',
            'expected_arrival' => 'nullable|date|after_or_equal:expected_departure',
            'estimated_arrival' => 'nullable|date',
            'eta_change_reason' => 'nullable|string|max:255',
            'items' => 'nullable|array',
            'items.*.item_name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.weight' => 'nullable|numeric|min:0',
        ]);

        $shipment = $this->shipmentService->createShipment($validated, $request->user()->id);

        return redirect()->route('shipments.show', $shipment)
            ->with('success', "Shipment {$shipment->shipment_number} successfully registered!");
    }

    public function show(Request $request, Shipment $shipment)
    {
        $user = $request->user();
        if ($user->isCustomer() && $shipment->customer_id !== $user->id) {
            abort(403, 'Unauthorized access to this shipment.');
        }

        $shipment->load([
            'customer',
            'carrier',
            'origin',
            'destination',
            'items',
            'trackingEvents.location',
            'trackingEvents.user',
            'exceptions' => fn($q) => $q->latest('detected_at')
        ]);

        // Evaluate ETA & delay status (comparing estimated_arrival with expected_arrival)
        $delayInfo = $this->etaService->evaluateDelay(
            $shipment->expected_arrival,
            $shipment->estimated_arrival,
            $shipment->current_status
        );

        // Fetch live weather for destination or current position
        $targetLat = $shipment->destination->latitude ?? 1.2847;
        $targetLng = $shipment->destination->longitude ?? 103.8398;
        $weather = $this->externalService->getWeather((float)$targetLat, (float)$targetLng);

        $locations = Location::orderBy('name')->get();

        return view('shipments.show', compact('shipment', 'delayInfo', 'weather', 'locations'));
    }

    public function edit(Request $request, Shipment $shipment)
    {
        $this->authorizeOperatorOrAdmin($request);

        $carriers = Carrier::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $customers = User::where('role', 'customer')->orderBy('name')->get();

        return view('shipments.edit', compact('shipment', 'carriers', 'locations', 'customers'));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $this->authorizeOperatorOrAdmin($request);

        $validated = $request->validate([
            'carrier_id' => 'required|exists:carriers,id',
            'origin_id' => 'required|exists:locations,id',
            'destination_id' => 'required|exists:locations,id|different:origin_id',
            'cargo_type' => 'required|string|max:100',
            'weight' => 'nullable|numeric|min:0',
            'volume' => 'nullable|numeric|min:0',
            'expected_departure' => 'nullable|date',
            'expected_arrival' => 'nullable|date',
            'estimated_arrival' => 'nullable|date',
            'eta_change_reason' => 'nullable|string|max:255',
        ]);

        $this->shipmentService->updateShipment($shipment, $validated, $request->user()->id);

        return redirect()->route('shipments.show', $shipment)
            ->with('success', "Shipment {$shipment->shipment_number} updated successfully.");
    }

    public function destroy(Request $request, Shipment $shipment)
    {
        if (! $request->user()->isAdmin()) {
            abort(403, 'Only administrators can delete shipments.');
        }

        $shipmentNumber = $shipment->shipment_number;
        $shipment->delete();

        return redirect()->route('shipments.index')
            ->with('success', "Shipment {$shipmentNumber} has been deleted.");
    }

    protected function authorizeOperatorOrAdmin(Request $request): void
    {
        if (! $request->user()->canManageShipments()) {
            abort(403, 'Only Operators and Administrators can perform this action.');
        }
    }
}
