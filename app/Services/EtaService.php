<?php

namespace App\Services;

use Carbon\Carbon;

class EtaService
{
    /**
     * Calculate delay based on estimated or current event time vs expected arrival.
     * Thresholds read dynamically from config/cargotrace.php or environment.
     * Default per brief:
     * 0 - low_max (6h): LOW
     * > low_max - medium_max (24h): MEDIUM
     * > medium_max: HIGH
     */
    public function evaluateDelay(?Carbon $expectedArrival, ?Carbon $latestEventTime = null): array
    {
        if (! $expectedArrival) {
            return [
                'is_delayed' => false,
                'delay_hours' => 0,
                'severity' => 'LOW',
                'description' => 'Expected arrival date is not set.',
            ];
        }

        $checkTime = $latestEventTime ?? Carbon::now();

        if ($checkTime->greaterThan($expectedArrival)) {
            $delayHours = round($expectedArrival->diffInMinutes($checkTime) / 60, 1);
            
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
                'description' => "Shipment is delayed by {$delayHours} hours past expected arrival ({$expectedArrival->format('d M Y H:i')}). Thresholds: Low<={$lowMax}h, Medium<={$mediumMax}h.",
            ];
        }

        return [
            'is_delayed' => false,
            'delay_hours' => 0,
            'severity' => 'NONE',
            'description' => 'Shipment is on schedule.',
        ];
    }
}
