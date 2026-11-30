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
        try {
            $response = Http::timeout(3)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'current_weather' => true,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $current = $data['current_weather'] ?? null;
                if ($current) {
                    return [
                        'temperature' => $current['temperature'] . ' °C',
                        'windspeed' => $current['windspeed'] . ' km/h',
                        'weathercode' => $current['weathercode'],
                        'status' => 'OK',
                    ];
                }
            }
        } catch (\Throwable $e) {
            Log::warning("Weather API lookup failed: " . $e->getMessage());
        }

        return [
            'temperature' => '28.0 °C',
            'windspeed' => '12 km/h',
            'weathercode' => 0,
            'status' => 'OFFLINE_FALLBACK',
        ];
    }
}
