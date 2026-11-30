@extends('layouts.app')

@section('title', 'Manage Ports & Locations')

@section('header')
    <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">Master Data: Logistics Ports & Hubs</h2>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- New Location Form -->
        <div class="bg-white p-6 rounded-2xl border border-matcha-200 shadow-sm space-y-4">
            <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider text-matcha-700">Add New Location Hub</h4>
            
            <form method="POST" action="{{ route('admin.locations.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Port / Terminal Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Port of Belawan" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">City</label>
                        <input type="text" name="city" placeholder="Medan" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Country</label>
                        <input type="text" name="country" placeholder="Indonesia" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Latitude *</label>
                        <input type="number" step="0.000001" name="latitude" required placeholder="3.7850" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Longitude *</label>
                        <input type="number" step="0.000001" name="longitude" required placeholder="98.6850" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                    </div>
                </div>
                <button type="submit" class="w-full bg-matcha-600 hover:bg-matcha-700 text-white font-semibold text-xs py-2 px-4 rounded-xl shadow-sm transition">
                    Register Location
                </button>
            </form>
        </div>

        <!-- Location List Table -->
        <div class="bg-white rounded-2xl border border-matcha-200 shadow-sm overflow-hidden lg:col-span-2">
            <table class="min-w-full divide-y divide-slate-200 text-left text-xs text-slate-600">
                <thead class="bg-matcha-50/70 font-bold text-slate-700 uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-3 px-4">Location Name</th>
                        <th class="py-3 px-4">City / Country</th>
                        <th class="py-3 px-4">GPS Coordinates</th>
                        <th class="py-3 px-4">Origin / Dest Ships</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($locations as $loc)
                        <tr class="hover:bg-matcha-50/30 transition">
                            <td class="py-3 px-4 font-bold text-slate-800">{{ $loc->name }}</td>
                            <td class="py-3 px-4">{{ $loc->city }}, {{ $loc->country }}</td>
                            <td class="py-3 px-4 font-mono text-[11px] text-slate-500">
                                {{ $loc->latitude }}, {{ $loc->longitude }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full bg-matcha-100 text-matcha-800 font-bold text-[10px]">
                                    {{ $loc->origin_shipments_count }} out / {{ $loc->destination_shipments_count }} in
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400">No locations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4 border-t border-matcha-200">
                {{ $locations->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
