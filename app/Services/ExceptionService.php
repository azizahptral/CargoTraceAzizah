<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\AuditLog;
use App\Notifications\ShipmentExceptionRaisedNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ExceptionService
{
    public const VALID_TYPES = [
        'CUSTOMS_HOLD',
        'WEATHER_DELAY',
        'PORT_CONGESTION',
        'DAMAGED',
        'MISROUTED',
        'DOCUMENTATION_ISSUE',
    ];

    public const VALID_SEVERITIES = ['LOW', 'MEDIUM', 'HIGH'];
    public const VALID_STATUSES = ['OPEN', 'INVESTIGATING', 'RESOLVED'];

    public function createException(Shipment $shipment, array $data, int $userId): ShipmentException
    {
        return DB::transaction(function () use ($shipment, $data, $userId) {
            $exception = $shipment->exceptions()->create([
                'type' => $data['type'],
                'severity' => $data['severity'] ?? 'LOW',
                'status' => $data['status'] ?? 'OPEN',
                'description' => $data['description'] ?? null,
                'detected_at' => isset($data['detected_at']) ? Carbon::parse($data['detected_at']) : Carbon::now(),
            ]);

            // In-app notification to customer
            if ($shipment->customer) {
                $shipment->customer->notify(new ShipmentExceptionRaisedNotification([
                    'shipment_id' => $shipment->id,
                    'shipment_number' => $shipment->shipment_number,
                    'type' => $exception->type,
                    'severity' => $exception->severity,
                ]));
            }

            AuditLog::create([
                'user_id' => $userId,
                'action' => 'RAISE_EXCEPTION',
                'entity_type' => ShipmentException::class,
                'entity_id' => $exception->id,
                'description' => "Exception [{$exception->type}] ({$exception->severity}) logged for shipment {$shipment->shipment_number}",
            ]);

            return $exception;
        });
    }

    public function updateException(ShipmentException $exception, array $data, int $userId): ShipmentException
    {
        return DB::transaction(function () use ($exception, $data, $userId) {
            $updateData = [];

            if (isset($data['status'])) {
                $updateData['status'] = $data['status'];
                if ($data['status'] === 'RESOLVED' && empty($exception->resolved_at)) {
                    $updateData['resolved_at'] = Carbon::now();
                }
            }

            if (isset($data['severity'])) {
                $updateData['severity'] = $data['severity'];
            }

            if (isset($data['description'])) {
                $updateData['description'] = $data['description'];
            }

            $exception->update($updateData);

            AuditLog::create([
                'user_id' => $userId,
                'action' => 'UPDATE_EXCEPTION',
                'entity_type' => ShipmentException::class,
                'entity_id' => $exception->id,
                'description' => "Exception #{$exception->id} updated to status {$exception->status}",
            ]);

            return $exception->fresh();
        });
    }
}
