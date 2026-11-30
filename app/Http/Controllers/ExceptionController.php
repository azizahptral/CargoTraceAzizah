<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\Request;

class ExceptionController extends Controller
{
    protected ExceptionService $exceptionService;

    public function __construct(ExceptionService $exceptionService)
    {
        $this->exceptionService = $exceptionService;
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $query = ShipmentException::with('shipment.customer');

        if ($user->isCustomer()) {
            $query->whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            });
        }

        $status = $request->input('status');
        if ($status) {
            $query->where('status', $status);
        }

        $exceptions = $query->latest('detected_at')->paginate(10)->withQueryString();

        return view('exceptions.index', compact('exceptions', 'status'));
    }

    public function store(Request $request, Shipment $shipment)
    {
        if (! $request->user()->canManageShipments()) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'type' => 'required|in:' . implode(',', ExceptionService::VALID_TYPES),
            'severity' => 'required|in:' . implode(',', ExceptionService::VALID_SEVERITIES),
            'status' => 'required|in:' . implode(',', ExceptionService::VALID_STATUSES),
            'description' => 'required|string',
            'detected_at' => 'nullable|date',
        ]);

        $this->exceptionService->createException($shipment, $validated, $request->user()->id);

        return redirect()->route('shipments.show', $shipment)
            ->with('success', "Exception reported successfully.");
    }

    public function update(Request $request, ShipmentException $exception)
    {
        if (! $request->user()->canManageShipments()) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', ExceptionService::VALID_STATUSES),
            'severity' => 'nullable|in:' . implode(',', ExceptionService::VALID_SEVERITIES),
            'description' => 'nullable|string',
        ]);

        $this->exceptionService->updateException($exception, $validated, $request->user()->id);

        return back()->with('success', "Exception status updated to {$validated['status']}.");
    }
}
