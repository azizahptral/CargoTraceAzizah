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

        try {
            $carrier = Carrier::create([
                'name' => trim($validated['name']),
                'code' => strtoupper(trim($validated['code'])),
                'contact_email' => $validated['contact_email'] ?? null,
                'phone' => $validated['phone'] ?? null,
            ]);

            if (auth()->check()) {
                AuditLog::create([
                    'user_id' => auth()->id(),
                    'action' => 'CREATE_CARRIER',
                    'entity_type' => Carrier::class,
                    'entity_id' => $carrier->id,
                    'description' => "Admin registered carrier {$carrier->name} ({$carrier->code})",
                ]);
            }

            return redirect()->route('admin.carriers')->with('success', "Carrier {$carrier->name} successfully registered.");
        } catch (\Exception $e) {
            return redirect()->route('admin.carriers')->with('error', 'Failed to register carrier: ' . $e->getMessage());
        }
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

        try {
            $location = Location::create([
                'name' => trim($validated['name']),
                'city' => trim($validated['city'] ?? ''),
                'country' => trim($validated['country'] ?? ''),
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
            ]);

            if (auth()->check()) {
                AuditLog::create([
                    'user_id' => auth()->id(),
                    'action' => 'CREATE_LOCATION',
                    'entity_type' => Location::class,
                    'entity_id' => $location->id,
                    'description' => "Admin added location {$location->name} ({$location->country})",
                ]);
            }

            return redirect()->route('admin.locations')->with('success', "Location {$location->name} added successfully.");
        } catch (\Exception $e) {
            return redirect()->route('admin.locations')->with('error', 'Failed to add location: ' . $e->getMessage());
        }
    }

    public function auditLogsIndex()
    {
        $logs = AuditLog::with('user')->latest()->paginate(15);
        return view('admin.audit_logs', compact('logs'));
    }
}
