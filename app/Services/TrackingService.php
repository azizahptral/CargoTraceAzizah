<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\AuditLog;
use App\Notifications\ShipmentStatusUpdatedNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TrackingService
{
    protected ShipmentService $shipmentService;
    protected EtaService $etaService;

    public function __construct(ShipmentService $shipmentService, EtaService $etaService)
    {
        $this->shipmentService = $shipmentService;
        $this->etaService = $etaService;
    }

    public function recordEvent(Shipment $shipment, array $data, int $userId): TrackingEvent
    {
        return DB::transaction(function () use ($shipment, $data, $userId) {
            $newStatus = $data['status'];
            $eventTime = isset($data['event_time']) ? Carbon::parse($data['event_time']) : Carbon::now();

            // Validate time order against latest existing event
            $latestEvent = $shipment->trackingEvents()->orderBy('event_time', 'desc')->first();
            if ($latestEvent && $eventTime->lt($latestEvent->event_time)) {
                throw ValidationException::withMessages([
                    'event_time' => ["New tracking event time cannot be earlier than the most recent event ({$latestEvent->event_time->format('Y-m-d H:i')})."],
                ]);
            }

            // Validate status progression if status changes
            if ($newStatus !== $shipment->current_status) {
                $this->shipmentService->validateStatusTransition($shipment->current_status, $newStatus);
            }

            // Create tracking event
            $event = $shipment->trackingEvents()->create([
                'user_id' => $userId,
                'location_id' => $data['location_id'] ?? null,
                'status' => $newStatus,
                'event_time' => $eventTime,
                'location_name' => $data['location_name'] ?? null,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'description' => $data['description'] ?? null,
            ]);

            // Update shipment current status
            $shipmentUpdate = [
                'current_status' => $newStatus,
            ];

            // If an updated estimated arrival or reason is passed
            if (!empty($data['estimated_arrival'])) {
                $shipmentUpdate['estimated_arrival'] = Carbon::parse($data['estimated_arrival']);
            }
            if (!empty($data['eta_change_reason'])) {
                $shipmentUpdate['eta_change_reason'] = $data['eta_change_reason'];
            }

            $shipment->update($shipmentUpdate);

            // Check if this event causes or updates a delay using estimated_arrival
            $delayInfo = $this->etaService->evaluateDelay($shipment->expected_arrival, $shipment->estimated_arrival ?? $eventTime, $newStatus);
            if ($delayInfo['is_delayed'] && $newStatus !== 'DELIVERED') {
                $existingOpenDelay = $shipment->exceptions()
                    ->where(function ($q) {
                        $q->where('type', 'WEATHER_DELAY')
                          ->orWhere('type', 'PORT_CONGESTION');
                    })
                    ->where('status', 'OPEN')
                    ->first();

                if (! $existingOpenDelay) {
                    $shipment->exceptions()->create([
                        'type' => 'PORT_CONGESTION',
                        'severity' => $delayInfo['severity'],
                        'status' => 'OPEN',
                        'description' => "Automated delay alert: {$delayInfo['description']}",
                        'detected_at' => $eventTime,
                    ]);
                }
            }

            // In-app notification to the customer
            if ($shipment->customer) {
                $shipment->customer->notify(new ShipmentStatusUpdatedNotification([
                    'shipment_id' => $shipment->id,
                    'shipment_number' => $shipment->shipment_number,
                    'status' => $newStatus,
                    'location' => $data['location_name'] ?? 'Transit Point',
                ]));
            }

            AuditLog::create([
                'user_id' => $userId,
                'action' => 'ADD_TRACKING_EVENT',
                'entity_type' => TrackingEvent::class,
                'entity_id' => $event->id,
                'description' => "Status transitioned to {$newStatus} at " . ($data['location_name'] ?? 'checkpoint'),
            ]);

            return $event;
        });
    }
}
