<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\Location;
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

    /**
     * Enforce Southeast Asian regional bounds for origin and destination ports
     */
    public function validateRegionalLocation(int $originId, int $destinationId): void
    {
        $allowedCountries = config('cargotrace.allowed_countries', [
            'Indonesia', 'Singapore', 'Malaysia', 'Thailand', 'Vietnam',
            'Philippines', 'Brunei', 'Cambodia', 'Laos', 'Myanmar'
        ]);

        $origin = Location::find($originId);
        $destination = Location::find($destinationId);

        if (! $origin || ! in_array($origin->country, $allowedCountries)) {
            throw ValidationException::withMessages([
                'origin_id' => ["The origin port [{$origin?->name} ({$origin?->country})] must be located within Southeast Asia (ASEAN). Allowed countries: " . implode(', ', $allowedCountries)],
            ]);
        }

        if (! $destination || ! in_array($destination->country, $allowedCountries)) {
            throw ValidationException::withMessages([
                'destination_id' => ["The destination port [{$destination?->name} ({$destination?->country})] must be located within Southeast Asia (ASEAN). Allowed countries: " . implode(', ', $allowedCountries)],
            ]);
        }
    }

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
        // Enforce Southeast Asia regional compliance in backend
        $this->validateRegionalLocation((int)$data['origin_id'], (int)$data['destination_id']);

        return DB::transaction(function () use ($data, $userId) {
            $shipmentNumber = $data['shipment_number'] ?? ('CGT-SEA-' . strtoupper(uniqid()));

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
                'estimated_arrival' => $data['estimated_arrival'] ?? ($data['expected_arrival'] ?? null),
                'eta_change_reason' => $data['eta_change_reason'] ?? null,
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
        // Enforce Southeast Asia regional compliance if updating locations
        $originId = $data['origin_id'] ?? $shipment->origin_id;
        $destId = $data['destination_id'] ?? $shipment->destination_id;
        $this->validateRegionalLocation((int)$originId, (int)$destId);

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
