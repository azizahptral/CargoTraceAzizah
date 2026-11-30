<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    public function carriersIndex()
    {
        $carriers = Carrier::withCount('shipments')->orderBy('name')->paginate(10);
        return view('admin.carriers', compact('carriers'));
    }

    public function carrierStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:carriers,code',
            'contact_email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        Carrier::create($validated);
        return back()->with('success', "Carrier {$validated['name']} registered.");
    }

    public function locationsIndex()
    {
        $locations = Location::withCount(['originShipments', 'destinationShipments'])->orderBy('name')->paginate(10);
        return view('admin.locations', compact('locations'));
    }

    public function locationStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        Location::create($validated);
        return back()->with('success', "Location {$validated['name']} added.");
    }

    public function auditLogsIndex()
    {
        $logs = AuditLog::with('user')->latest()->paginate(15);
        return view('admin.audit_logs', compact('logs'));
    }
}
