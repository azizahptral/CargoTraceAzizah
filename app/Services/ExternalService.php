<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExternalService
{
    /**
     * Get weather information for coordinate using Open-Meteo free API (no key required)
     * Gracefully fails if offline or timeout.
     */
    public function getWeather(float $latitude, float $longitude): ?array
    {
        $startedAt = microtime(true);

        try {
            $response = Http::timeout(3)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'current_weather' => true,
            ]);

            $pingMs = (int) round((microtime(true) - $startedAt) * 1000);

            if ($response->successful()) {
                $data = $response->json();
                $current = $data['current_weather'] ?? null;
                if ($current) {
                    $code = (int) ($current['weathercode'] ?? 0);

                    return [
                        'temperature' => $current['temperature'] . ' °C',
                        'windspeed' => $current['windspeed'] . ' km/h',
                        'weathercode' => $code,
                        'condition' => $this->describeWeatherCode($code),
                        'status' => 'OK',
                        'ping_ms' => $pingMs,
                        'checked_at' => now()->format('H:i:s'),
                    ];
                }
            }
        } catch (\Throwable $e) {
            Log::warning("Weather API lookup failed: " . $e->getMessage());
        }

        $pingMs = (int) round((microtime(true) - $startedAt) * 1000);

        return [
            'temperature' => '28.0 °C',
            'windspeed' => '12 km/h',
            'weathercode' => 0,
            'condition' => 'Cerah (Fallback)',
            'status' => 'OFFLINE_FALLBACK',
            'ping_ms' => $pingMs,
            'checked_at' => now()->format('H:i:s'),
        ];
    }

    /**
     * Map WMO weather interpretation code to concise Indonesian label.
     */
    protected function describeWeatherCode(int $code): string
    {
        return match (true) {
            $code === 0 => 'Cerah',
            in_array($code, [1, 2, 3], true) => 'Berawan Sebagian',
            in_array($code, [45, 48], true) => 'Berkabut',
            in_array($code, [51, 53, 55, 56, 57], true) => 'Gerimis',
            in_array($code, [61, 63, 65, 66, 67, 80, 81, 82], true) => 'Hujan',
            in_array($code, [95, 96, 99], true) => 'Badai Petir',
            default => 'Cerah Berawan',
        };
    }
}
