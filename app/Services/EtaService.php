<?php

namespace App\Services;

use Carbon\Carbon;

class EtaService
{
    /**
     * Calculate delay based on estimated_arrival (ETA) vs expected_arrival (SLA schedule).
     * If estimated_arrival is not explicitly set, falls back to latestEventTime or current time.
     *
     * Business rules:
     * - DELIVERED shipments must NOT be considered delayed if delivered on time, or their delay status
     *   is frozen to the delivery checkpoint rather than continuously growing with current wall-clock time.
     * - Thresholds read dynamically from config/cargotrace.php or environment.
     * - 0 - low_max (e.g., 6h): LOW
     * - > low_max - medium_max (e.g., 24h): MEDIUM
     * - > medium_max: HIGH
     */
    public function evaluateDelay(?Carbon $expectedArrival, ?Carbon $estimatedArrival = null, ?string $currentStatus = null): array
    {
        if (! $expectedArrival) {
            return [
                'is_delayed' => false,
                'delay_hours' => 0,
                'severity' => 'NONE',
                'description' => 'Expected arrival date is not set.',
            ];
        }

        // If the shipment is already delivered, it is frozen and not actively running late
        if ($currentStatus === 'DELIVERED') {
            return [
                'is_delayed' => false,
                'delay_hours' => 0,
                'severity' => 'NONE',
                'description' => 'Shipment has reached final destination (DELIVERED).',
            ];
        }

        // Target ETA to compare against expected arrival SLA
        $targetEta = $estimatedArrival ?? Carbon::now();

        if ($targetEta->greaterThan($expectedArrival)) {
            $delayHours = round($expectedArrival->diffInMinutes($targetEta) / 60, 1);

            $lowMax = config('cargotrace.delay_thresholds.low_max', 6);
            $mediumMax = config('cargotrace.delay_thresholds.medium_max', 24);

            $severity = 'LOW';
            if ($delayHours > $mediumMax) {
                $severity = 'HIGH';
            } elseif ($delayHours > $lowMax) {
                $severity = 'MEDIUM';
            }

            return [
                'is_delayed' => true,
                'delay_hours' => $delayHours,
                'severity' => $severity,
                'description' => "Delay detected: Estimated arrival ({$targetEta->format('d M Y H:i')}) exceeds expected schedule ({$expectedArrival->format('d M Y H:i')}) by {$delayHours} hours.",
            ];
        }

        return [
            'is_delayed' => false,
            'delay_hours' => 0,
            'severity' => 'NONE',
            'description' => 'Shipment is on schedule within expected SLA.',
        ];
    }
}
