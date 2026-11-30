<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Services\TrackingService;
use Illuminate\Http\Request;

class TrackingEventController extends Controller
{
    protected TrackingService $trackingService;

    public function __construct(TrackingService $trackingService)
    {
        $this->trackingService = $trackingService;
    }

    public function store(Request $request, Shipment $shipment)
    {
        if (! $request->user()->canManageShipments()) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'status' => 'required|string',
            'event_time' => 'required|date',
            'location_name' => 'nullable|string|max:255',
            'location_id' => 'nullable|exists:locations,id',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'description' => 'nullable|string',
        ]);

        $this->trackingService->recordEvent($shipment, $validated, $request->user()->id);

        return redirect()->route('shipments.show', $shipment)
            ->with('success', "Tracking checkpoint recorded! Current status updated to: {$validated['status']}");
    }
}
