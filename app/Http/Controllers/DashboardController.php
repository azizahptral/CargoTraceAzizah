<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\Carrier;
use App\Models\AuditLog;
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
        
        // Count delayed shipments
        $delayedCount = (clone $shipmentsQuery)
            ->where('current_status', '!=', 'DELIVERED')
            ->whereNotNull('expected_arrival')
            ->where('expected_arrival', '<', now())
            ->count();

        // Exceptions
        $openExceptionsQuery = ShipmentException::where('status', '!=', 'RESOLVED');
        if ($user->isCustomer()) {
            $openExceptionsQuery->whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            });
        }
        $openExceptions = $openExceptionsQuery->count();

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
            'recentShipments',
            'statusCounts',
            'recentExceptions'
        ));
    }
}
