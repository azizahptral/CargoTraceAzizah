<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShipmentService
{
    /**
     * Allowed lifecycle transitions
     * CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED
     */
    protected array $allowedTransitions = [
        'CREATED' => ['BOOKED', 'CANCELLED'],
        'BOOKED' => ['PICKED_UP', 'CANCELLED'],
        'PICKED_UP' => ['IN_TRANSIT'],
        'IN_TRANSIT' => ['DELIVERED', 'CUSTOMS_HOLD', 'OUT_FOR_DELIVERY'],
        'CUSTOMS_HOLD' => ['IN_TRANSIT', 'DELIVERED'],
        'OUT_FOR_DELIVERY' => ['DELIVERED'],
        'DELIVERED' => [], // Terminal status
        'CANCELLED' => [], // Terminal status
    ];

    public function validateStatusTransition(string $currentStatus, string $newStatus): void
    {
        $allowed = $this->allowedTransitions[$currentStatus] ?? [];

        if (! in_array($newStatus, $allowed)) {
            throw ValidationException::withMessages([
                'status' => ["Invalid status transition from '{$currentStatus}' to '{$newStatus}'. Allowed: " . (implode(', ', $allowed) ?: 'None (Terminal state)')],
            ]);
        }
    }

    public function createShipment(array $data, int $userId): Shipment
    {
        return DB::transaction(function () use ($data, $userId) {
            $shipmentNumber = $data['shipment_number'] ?? ('CGT-' . strtoupper(uniqid()));

            $shipment = Shipment::create([
                'shipment_number' => $shipmentNumber,
                'customer_id' => $data['customer_id'],
                'created_by' => $userId,
                'carrier_id' => $data['carrier_id'],
                'origin_id' => $data['origin_id'],
                'destination_id' => $data['destination_id'],
                'cargo_type' => $data['cargo_type'],
                'weight' => $data['weight'] ?? null,
                'volume' => $data['volume'] ?? null,
                'expected_departure' => $data['expected_departure'] ?? null,
                'expected_arrival' => $data['expected_arrival'] ?? null,
                'current_status' => 'CREATED',
            ]);

            if (!empty($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    $shipment->items()->create([
                        'item_name' => $item['item_name'],
                        'description' => $item['description'] ?? null,
                        'quantity' => $item['quantity'] ?? 1,
                        'weight' => $item['weight'] ?? null,
                    ]);
                }
            }

            AuditLog::create([
                'user_id' => $userId,
                'action' => 'CREATE_SHIPMENT',
                'entity_type' => Shipment::class,
                'entity_id' => $shipment->id,
                'description' => "Shipment {$shipment->shipment_number} created with initial status CREATED.",
            ]);

            return $shipment;
        });
    }

    public function updateShipment(Shipment $shipment, array $data, int $userId): Shipment
    {
        return DB::transaction(function () use ($shipment, $data, $userId) {
            $shipment->update($data);

            AuditLog::create([
                'user_id' => $userId,
                'action' => 'UPDATE_SHIPMENT',
                'entity_type' => Shipment::class,
                'entity_id' => $shipment->id,
                'description' => "Shipment {$shipment->shipment_number} details updated.",
            ]);

            return $shipment->fresh();
        });
    }
}
