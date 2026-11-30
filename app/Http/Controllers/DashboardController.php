<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\Carrier;
use App\Models\Location;
use App\Services\EtaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    protected EtaService $etaService;

    public function __construct(EtaService $etaService)
    {
        $this->etaService = $etaService;
    }

    public function index(Request $request)
    {
        $user = $request->user();

        // Scope query according to role
        $shipmentsQuery = Shipment::query();
        if ($user->isCustomer()) {
            $shipmentsQuery->where('customer_id', $user->id);
        }

        $totalShipments = (clone $shipmentsQuery)->count();
        $inTransit = (clone $shipmentsQuery)->whereIn('current_status', ['IN_TRANSIT', 'OUT_FOR_DELIVERY', 'PICKED_UP'])->count();
        $delivered = (clone $shipmentsQuery)->where('current_status', 'DELIVERED')->count();

        // Count active delayed shipments using ETA > expected arrival and NOT yet DELIVERED
        $delayedCount = (clone $shipmentsQuery)
            ->where('current_status', '!=', 'DELIVERED')
            ->whereNotNull('expected_arrival')
            ->where(function ($q) {
                $q->where(function ($sub) {
                    $sub->whereNotNull('estimated_arrival')
                        ->whereColumn('estimated_arrival', '>', 'expected_arrival');
                })->orWhere(function ($sub) {
                    $sub->whereNull('estimated_arrival')
                        ->where('expected_arrival', '<', now());
                });
            })
            ->count();

        // Control Tower Advanced KPI 1: On-Time Delivery Rate (%)
        $deliveredShipments = (clone $shipmentsQuery)->where('current_status', 'DELIVERED')->get();
        $onTimeDeliveredCount = 0;
        foreach ($deliveredShipments as $ds) {
            $lastEvent = $ds->trackingEvents()->where('status', 'DELIVERED')->orderBy('event_time', 'desc')->first();
            $deliveryTime = $lastEvent?->event_time ?? $ds->updated_at;
            if ($ds->expected_arrival && $deliveryTime->lte($ds->expected_arrival)) {
                $onTimeDeliveredCount++;
            }
        }
        $onTimeDeliveryRate = $delivered > 0 ? round(($onTimeDeliveredCount / $delivered) * 100, 1) : 100.0;

        // Control Tower Advanced KPI 2: Average Delay Duration (in Hours)
        $delayedShipments = (clone $shipmentsQuery)
            ->where('current_status', '!=', 'DELIVERED')
            ->whereNotNull('expected_arrival')
            ->get();
        $totalDelayHours = 0;
        $delayedWithHoursCount = 0;
        foreach ($delayedShipments as $ds) {
            $eta = $ds->estimated_arrival ?? now();
            if ($eta->gt($ds->expected_arrival)) {
                $totalDelayHours += round($ds->expected_arrival->diffInMinutes($eta) / 60, 1);
                $delayedWithHoursCount++;
            }
        }
        $avgDelayDuration = $delayedWithHoursCount > 0 ? round($totalDelayHours / $delayedWithHoursCount, 1) : 0;

        // Exceptions
        $openExceptionsQuery = ShipmentException::where('status', '!=', 'RESOLVED');
        if ($user->isCustomer()) {
            $openExceptionsQuery->whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            });
        }
        $openExceptions = $openExceptionsQuery->count();

        // Control Tower Advanced KPI 3: Exception Resolution Time (Average hours to resolve)
        $resolvedExceptions = ShipmentException::where('status', 'RESOLVED')
            ->whereNotNull('resolved_at')
            ->when($user->isCustomer(), function ($q) use ($user) {
                $q->whereHas('shipment', fn($s) => $s->where('customer_id', $user->id));
            })
            ->get();
        $totalResolutionHours = 0;
        foreach ($resolvedExceptions as $re) {
            $totalResolutionHours += round($re->detected_at->diffInMinutes($re->resolved_at) / 60, 1);
        }
        $avgResolutionTime = $resolvedExceptions->count() > 0 ? round($totalResolutionHours / $resolvedExceptions->count(), 1) : 0;

        // Control Tower Advanced KPI 4: Shipments by Southeast Asian Country
        $countryBreakdown = (clone $shipmentsQuery)
            ->join('locations', 'shipments.destination_id', '=', 'locations.id')
            ->select('locations.country', DB::raw('count(*) as count'))
            ->groupBy('locations.country')
            ->pluck('count', 'locations.country')
            ->toArray();

        // Recent shipments
        $recentShipments = (clone $shipmentsQuery)
            ->with(['carrier', 'origin', 'destination', 'customer'])
            ->latest()
            ->take(6)
            ->get();

        // Shipment status distribution for charts
        $statusCounts = (clone $shipmentsQuery)
            ->select('current_status', DB::raw('count(*) as count'))
            ->groupBy('current_status')
            ->pluck('count', 'current_status')
            ->toArray();

        // Recent open exceptions list
        $recentExceptions = (clone $openExceptionsQuery)
            ->with('shipment')
            ->latest('detected_at')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalShipments',
            'inTransit',
            'delivered',
            'delayedCount',
            'openExceptions',
            'onTimeDeliveryRate',
            'avgDelayDuration',
            'avgResolutionTime',
            'countryBreakdown',
            'recentShipments',
            'statusCounts',
            'recentExceptions'
        ));
    }
}
