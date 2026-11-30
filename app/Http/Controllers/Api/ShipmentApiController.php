<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\ShipmentException;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use App\Services\ExceptionService;
use App\Services\EtaService;
use Illuminate\Http\Request;

class ShipmentApiController extends Controller
{
    protected ShipmentService $shipmentService;
    protected TrackingService $trackingService;
    protected ExceptionService $exceptionService;
    protected EtaService $etaService;

    public function __construct(
        ShipmentService $shipmentService,
        TrackingService $trackingService,
        ExceptionService $exceptionService,
        EtaService $etaService
    ) {
        $this->shipmentService = $shipmentService;
        $this->trackingService = $trackingService;
        $this->exceptionService = $exceptionService;
        $this->etaService = $etaService;
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $query = Shipment::with(['carrier', 'origin', 'destination', 'customer'])
            ->when($user->isCustomer(), function ($q) use ($user) {
                // Strictly restrict query to logged in customer
                $q->where('customer_id', $user->id);
            })
            ->when($request->search, function ($q, $search) {
                // Grouped in closure to prevent OR leak
                $q->where(function ($sub) use ($search) {
                    $sub->where('shipment_number', 'like', "%{$search}%")
                        ->orWhere('cargo_type', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($q, $status) {
                $q->where('current_status', $status);
            })
            ->when($request->carrier_id, function ($q, $id) {
                $q->where('carrier_id', $id);
            })
            ->when($request->origin_id, function ($q, $id) {
                $q->where('origin_id', $id);
            })
            ->when($request->destination_id, function ($q, $id) {
                $q->where('destination_id', $id);
            })
            ->when($request->departure_from, function ($q, $from) {
                $q->whereDate('expected_departure', '>=', $from);
            })
            ->when($request->departure_to, function ($q, $to) {
                $q->whereDate('expected_departure', '<=', $to);
            });

        $sortField = $request->input('sort_by', 'created_at');
        $sortDir = $request->input('sort_dir', 'desc');
        $allowedSorts = ['created_at', 'expected_departure', 'expected_arrival', 'shipment_number', 'weight'];
        if (! in_array($sortField, $allowedSorts)) {
            $sortField = 'created_at';
        }
        if (! in_array(strtolower($sortDir), ['asc', 'desc'])) {
            $sortDir = 'desc';
        }

        $shipments = $query->orderBy($sortField, $sortDir)->paginate($request->integer('per_page', 15));

        return response()->json($shipments);
    }

    public function store(Request $request)
    {
        if (! $request->user()->canManageShipments()) {
            return response()->json(['message' => 'Unauthorized. Only operators/admins can create shipments.'], 403);
        }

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
            'items.*.item_name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.weight' => 'nullable|numeric|min:0',
        ]);

        $shipment = $this->shipmentService->createShipment($validated, $request->user()->id);

        return response()->json([
            'message' => 'Shipment created successfully',
            'data' => $shipment->load(['items', 'carrier', 'origin', 'destination']),
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $user = $request->user();
        $shipment = Shipment::with(['carrier', 'origin', 'destination', 'customer', 'items', 'trackingEvents', 'exceptions'])
            ->findOrFail($id);

        if ($user->isCustomer() && $shipment->customer_id !== $user->id) {
            return response()->json(['message' => 'Forbidden. This shipment does not belong to you.'], 403);
        }

        $delay = $this->etaService->evaluateDelay($shipment->expected_arrival, $shipment->estimated_arrival, $shipment->current_status);

        return response()->json([
            'shipment' => $shipment,
            'delay_analysis' => $delay,
        ]);
    }

    public function update(Request $request, $id)
    {
        if (! $request->user()->canManageShipments()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $shipment = Shipment::findOrFail($id);

        $validated = $request->validate([
            'carrier_id' => 'sometimes|exists:carriers,id',
            'origin_id' => 'sometimes|exists:locations,id',
            'destination_id' => 'sometimes|exists:locations,id|different:origin_id',
            'cargo_type' => 'sometimes|string|max:100',
            'weight' => 'nullable|numeric|min:0',
            'volume' => 'nullable|numeric|min:0',
            'expected_departure' => 'nullable|date',
            'expected_arrival' => 'nullable|date',
            'estimated_arrival' => 'nullable|date',
            'eta_change_reason' => 'nullable|string|max:255',
        ]);

        $shipment = $this->shipmentService->updateShipment($shipment, $validated, $request->user()->id);

        return response()->json([
            'message' => 'Shipment updated successfully',
            'data' => $shipment,
        ]);
    }

    public function destroy(Request $request, $id)
    {
        if (! $request->user()->isAdmin()) {
            return response()->json(['message' => 'Only administrators can delete shipments.'], 403);
        }

        $shipment = Shipment::findOrFail($id);
        $shipment->delete();

        return response()->json(['message' => 'Shipment deleted successfully']);
    }

    public function getTracking(Request $request, $id)
    {
        $user = $request->user();
        $shipment = Shipment::findOrFail($id);

        if ($user->isCustomer() && $shipment->customer_id !== $user->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $events = $shipment->trackingEvents()->with('location')->orderBy('event_time', 'asc')->get();

        return response()->json([
            'shipment_id' => $shipment->id,
            'shipment_number' => $shipment->shipment_number,
            'current_status' => $shipment->current_status,
            'events' => $events,
        ]);
    }

    public function postTracking(Request $request, $id)
    {
        if (! $request->user()->canManageShipments()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $shipment = Shipment::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|string',
            'event_time' => 'required|date',
            'location_name' => 'nullable|string|max:255',
            'location_id' => 'nullable|exists:locations,id',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'estimated_arrival' => 'nullable|date',
            'eta_change_reason' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $event = $this->trackingService->recordEvent($shipment, $validated, $request->user()->id);

        return response()->json([
            'message' => 'Tracking checkpoint recorded',
            'data' => $event,
            'current_status' => $shipment->fresh()->current_status,
        ], 201);
    }

    public function getExceptions(Request $request, $id)
    {
        $user = $request->user();
        $shipment = Shipment::findOrFail($id);

        if ($user->isCustomer() && $shipment->customer_id !== $user->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return response()->json($shipment->exceptions()->latest('detected_at')->get());
    }

    public function postExceptions(Request $request, $id)
    {
        if (! $request->user()->canManageShipments()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $shipment = Shipment::findOrFail($id);

        $validated = $request->validate([
            'type' => 'required|in:' . implode(',', ExceptionService::VALID_TYPES),
            'severity' => 'required|in:' . implode(',', ExceptionService::VALID_SEVERITIES),
            'status' => 'required|in:' . implode(',', ExceptionService::VALID_STATUSES),
            'description' => 'required|string',
            'detected_at' => 'nullable|date',
        ]);

        $exception = $this->exceptionService->createException($shipment, $validated, $request->user()->id);

        return response()->json([
            'message' => 'Shipment exception created',
            'data' => $exception,
        ], 201);
    }

    public function patchException(Request $request, $id)
    {
        if (! $request->user()->canManageShipments()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $exception = ShipmentException::findOrFail($id);

        $validated = $request->validate([
            'status' => 'sometimes|in:' . implode(',', ExceptionService::VALID_STATUSES),
            'severity' => 'sometimes|in:' . implode(',', ExceptionService::VALID_SEVERITIES),
            'description' => 'sometimes|string',
        ]);

        $exception = $this->exceptionService->updateException($exception, $validated, $request->user()->id);

        return response()->json([
            'message' => 'Exception updated',
            'data' => $exception,
        ]);
    }

    public function deleteException(Request $request, $id)
    {
        if (! $request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized. Admin only.'], 403);
        }

        $exception = ShipmentException::findOrFail($id);
        $exception->delete();

        return response()->json(['message' => 'Exception deleted successfully']);
    }

    // Carriers API
    public function getCarriers()
    {
        return response()->json(Carrier::all());
    }

    public function postCarriers(Request $request)
    {
        if (! $request->user()->isAdmin()) {
            return response()->json(['message' => 'Admin only.'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string',
            'code' => 'required|string|unique:carriers,code',
            'contact_email' => 'nullable|email',
            'phone' => 'nullable|string',
        ]);

        $carrier = Carrier::create($validated);
        return response()->json($carrier, 201);
    }

    // Locations API
    public function getLocations()
    {
        return response()->json(Location::all());
    }

    public function postLocations(Request $request)
    {
        if (! $request->user()->isAdmin()) {
            return response()->json(['message' => 'Admin only.'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string',
            'city' => 'nullable|string',
            'country' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $location = Location::create($validated);
        return response()->json($location, 201);
    }
}
