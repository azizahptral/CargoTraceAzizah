<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Services\EtaService;
use App\Services\ExternalService;
use Illuminate\Http\Request;

class PublicTrackingController extends Controller
{
    protected EtaService $etaService;
    protected ExternalService $externalService;

    public function __construct(EtaService $etaService, ExternalService $externalService)
    {
        $this->etaService = $etaService;
        $this->externalService = $externalService;
    }

    public function index(Request $request)
    {
        $queryNumber = trim($request->input('shipment_number', ''));
        $shipment = null;
        $delayInfo = null;
        $weather = null;

        if (!empty($queryNumber)) {
            $shipment = Shipment::with([
                'carrier:id,name,code',
                'origin:id,name,city,country,latitude,longitude',
                'destination:id,name,city,country,latitude,longitude',
                'trackingEvents' => fn($q) => $q->orderBy('event_time', 'asc'),
            ])->where('shipment_number', $queryNumber)->first();

            if ($shipment) {
                $delayInfo = $this->etaService->evaluateDelay(
                    $shipment->expected_arrival,
                    $shipment->estimated_arrival,
                    $shipment->current_status
                );

                $targetLat = $shipment->destination->latitude ?? 1.2847;
                $targetLng = $shipment->destination->longitude ?? 103.8398;
                $weather = $this->externalService->getWeather((float)$targetLat, (float)$targetLng);
            }
        }

        return view('tracking.public', compact('queryNumber', 'shipment', 'delayInfo', 'weather'));
    }
}
