<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Services\CurrencyService;
use App\Services\ExternalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CurrencyConverterController extends Controller
{
    protected CurrencyService $currencyService;
    protected ExternalService $externalService;

    public function __construct(CurrencyService $currencyService, ExternalService $externalService)
    {
        $this->currencyService = $currencyService;
        $this->externalService = $externalService;
    }

    public function index(Request $request)
    {
        $data = $this->currencyService->getAseanRates();

        $amount = $request->float('amount', 1000.0);
        $from = strtoupper($request->input('from', 'USD'));
        $to = strtoupper($request->input('to', 'IDR'));

        if (!array_key_exists($from, $data['rates'])) {
            $from = 'USD';
        }
        if (!array_key_exists($to, $data['rates'])) {
            $to = 'IDR';
        }

        $result = $this->currencyService->convert($amount, $from, $to, $data['rates']);
        $weatherRegions = $this->getWeatherRegions();
        $locations = Location::orderBy('country')->orderBy('name')->get();

        return view('currency.index', compact(
            'data',
            'amount',
            'from',
            'to',
            'result',
            'weatherRegions',
            'locations'
        ));
    }

    /**
     * Manual ping endpoint to fetch live temperature & weather for an ASEAN country or registered port/region.
     */
    public function weatherPing(Request $request): JsonResponse
    {
        $regionKey = strtoupper((string) $request->input('region', ''));
        $locationId = $request->input('location_id');

        if ($locationId) {
            $location = Location::find($locationId);
            if (!$location) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lokasi atau daerah tidak ditemukan.',
                ], 404);
            }

            $weather = $this->externalService->getWeather((float) $location->latitude, (float) $location->longitude);

            return response()->json(array_merge($weather, [
                'success' => true,
                'key' => 'LOC_' . $location->id,
                'country' => $location->country ?: 'ASEAN',
                'region' => trim(($location->city ? $location->city . ' - ' : '') . $location->name),
                'latitude' => (float) $location->latitude,
                'longitude' => (float) $location->longitude,
            ]));
        }

        $regions = $this->getWeatherRegions();
        if (!isset($regions[$regionKey])) {
            return response()->json([
                'success' => false,
                'message' => 'Kode negara/wilayah tidak valid.',
            ], 404);
        }

        $target = $regions[$regionKey];
        $weather = $this->externalService->getWeather($target['latitude'], $target['longitude']);

        return response()->json(array_merge($weather, [
            'success' => true,
            'key' => $target['key'],
            'currency' => $target['currency'],
            'country' => $target['country'],
            'region' => $target['region'],
            'latitude' => $target['latitude'],
            'longitude' => $target['longitude'],
        ]));
    }

    /**
     * Reference ASEAN country/port coordinates aligned with the currency table.
     */
    protected function getWeatherRegions(): array
    {
        return [
            'ID' => [
                'key' => 'ID',
                'currency' => 'IDR',
                'country' => 'Indonesia',
                'region' => 'Jakarta (Tanjung Priok)',
                'latitude' => -6.1022,
                'longitude' => 106.8824,
            ],
            'SG' => [
                'key' => 'SG',
                'currency' => 'SGD',
                'country' => 'Singapore',
                'region' => 'Singapore (PSA Hub)',
                'latitude' => 1.2847,
                'longitude' => 103.8398,
            ],
            'MY' => [
                'key' => 'MY',
                'currency' => 'MYR',
                'country' => 'Malaysia',
                'region' => 'Selangor (Port Klang)',
                'latitude' => 2.9998,
                'longitude' => 101.3928,
            ],
            'TH' => [
                'key' => 'TH',
                'currency' => 'THB',
                'country' => 'Thailand',
                'region' => 'Chonburi / Bangkok',
                'latitude' => 13.0827,
                'longitude' => 100.8837,
            ],
            'VN' => [
                'key' => 'VN',
                'currency' => 'VND',
                'country' => 'Vietnam',
                'region' => 'Ho Chi Minh City (Cat Lai)',
                'latitude' => 10.7601,
                'longitude' => 106.7938,
            ],
            'PH' => [
                'key' => 'PH',
                'currency' => 'PHP',
                'country' => 'Philippines',
                'region' => 'Manila (Port of Manila)',
                'latitude' => 14.5995,
                'longitude' => 120.9842,
            ],
        ];
    }
}
