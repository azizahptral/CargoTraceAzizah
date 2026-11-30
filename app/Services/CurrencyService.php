<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CurrencyService
{
    /**
     * Get live currency exchange rates for Southeast Asian & Global Currencies via ExchangeRate-API (Free open endpoint)
     * Base: USD
     */
    public function getAseanRates(): array
    {
        // Safe offline / fallback rates in case external network is unreachable
        $fallback = [
            'base' => 'USD',
            'updated_at' => now()->format('d M Y H:i'),
            'rates' => [
                'USD' => 1.0,
                'IDR' => 16250.0,
                'SGD' => 1.34,
                'MYR' => 4.45,
                'THB' => 36.5,
                'VND' => 25400.0,
                'PHP' => 58.5,
            ],
            'source' => 'OFFLINE_FALLBACK',
        ];

        try {
            $response = Http::timeout(4)->get('https://open.er-api.com/v6/latest/USD');
            if ($response->successful()) {
                $data = $response->json();
                $rates = $data['rates'] ?? [];

                return [
                    'base' => 'USD',
                    'updated_at' => isset($data['time_last_update_utc']) ? date('d M Y H:i', strtotime($data['time_last_update_utc'])) : now()->format('d M Y H:i'),
                    'rates' => [
                        'USD' => 1.0,
                        'IDR' => (float)($rates['IDR'] ?? 16250.0),
                        'SGD' => (float)($rates['SGD'] ?? 1.34),
                        'MYR' => (float)($rates['MYR'] ?? 4.45),
                        'THB' => (float)($rates['THB'] ?? 36.5),
                        'VND' => (float)($rates['VND'] ?? 25400.0),
                        'PHP' => (float)($rates['PHP'] ?? 58.5),
                    ],
                    'source' => 'LIVE_API (open.er-api.com)',
                ];
            }
        } catch (\Throwable $e) {
            Log::warning("Currency API lookup failed: " . $e->getMessage());
        }

        return $fallback;
    }

    /**
     * Convert an amount between two currencies
     */
    public function convert(float $amount, string $from, string $to, array $rates): float
    {
        $rateFrom = $rates[$from] ?? 1.0;
        $rateTo = $rates[$to] ?? 1.0;

        if ($rateFrom <= 0) return 0.0;

        // Convert to USD first then to Target
        $amountInUsd = $amount / $rateFrom;
        return round($amountInUsd * $rateTo, 2);
    }
}
