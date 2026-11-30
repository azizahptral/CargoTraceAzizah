@extends('layouts.app')

@section('title', 'Shipments Directory')

@section('header')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">
                {{ __('Shipment Visibility Directory') }}
            </h2>
            <p class="text-xs text-slate-500 mt-1">Multi-filter search, server-side pagination, status lifecycle & exception tracking.</p>
        </div>
        @if(Auth::user()->canManageShipments())
            <a href="{{ route('shipments.create') }}" class="inline-flex items-center px-4 py-2 bg-matcha-600 hover:bg-matcha-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Create Shipment
            </a>
        @endif
    </div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    
    <!-- Comprehensive Filter Card (Per UAS Requirements) -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-matcha-200 shadow-sm space-y-4">
        <div class="flex items-center justify-between border-b border-matcha-100 pb-3">
            <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider text-matcha-700">Advanced Filter & Server Sorting</h4>
            <span class="text-[11px] text-slate-400">Total Found: {{ $shipments->total() }} shipments</span>
        </div>

        <form method="GET" action="{{ route('shipments.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Search Keyword -->
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Search Reference / Cargo</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="e.g. CGT-2026 or Textile" 
                           class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Status Lifecycle</label>
                    <select name="status" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                        <option value="">All Statuses</option>
                        @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'CUSTOMS_HOLD', 'DELIVERED', 'CANCELLED'] as $st)
                            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Carrier Filter -->
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Carrier Line</label>
                    <select name="carrier_id" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                        <option value="">All Carriers</option>
                        @foreach($carriers as $c)
                            <option value="{{ $c->id }}" {{ request('carrier_id') == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->code }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Delay Condition -->
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Delay Condition</label>
                    <select name="delay_status" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                        <option value="">Any Schedule</option>
                        <option value="delayed" {{ request('delay_status') === 'delayed' ? 'selected' : '' }}>Delayed Only</option>
                        <option value="ontime" {{ request('delay_status') === 'ontime' ? 'selected' : '' }}>On-Time / Delivered</option>
                    </select>
                </div>

                <!-- Origin Port -->
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Origin Port</label>
                    <select name="origin_id" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                        <option value="">All Origins</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('origin_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Destination Port -->
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Destination Port</label>
                    <select name="destination_id" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                        <option value="">All Destinations</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('destination_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Departure Date From -->
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Departure Date From</label>
                    <input type="date" name="departure_from" value="{{ request('departure_from') }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>

                <!-- Departure Date To -->
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Departure Date To</label>
                    <input type="date" name="departure_to" value="{{ request('departure_to') }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>
            </div>

            <!-- Sorting & Action Row -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-3 border-t border-slate-100">
                <div class="flex items-center space-x-2 w-full sm:w-auto">
                    <span class="text-xs font-semibold text-slate-600">Sort By:</span>
                    <select name="sort_by" class="text-xs rounded-xl border-slate-300 py-1.5 focus:border-matcha-500">
                        <option value="created_at" {{ request('sort_by', 'created_at') === 'created_at' ? 'selected' : '' }}>Creation Date</option>
                        <option value="expected_departure" {{ request('sort_by') === 'expected_departure' ? 'selected' : '' }}>Departure Date</option>
                        <option value="expected_arrival" {{ request('sort_by') === 'expected_arrival' ? 'selected' : '' }}>Arrival (ETA)</option>
                        <option value="shipment_number" {{ request('sort_by') === 'shipment_number' ? 'selected' : '' }}>Shipment Number</option>
                    </select>
                    <select name="sort_dir" class="text-xs rounded-xl border-slate-300 py-1.5 focus:border-matcha-500">
                        <option value="desc" {{ request('sort_dir', 'desc') === 'desc' ? 'selected' : '' }}>Descending &darr;</option>
                        <option value="asc" {{ request('sort_dir') === 'asc' ? 'selected' : '' }}>Ascending &uarr;</option>
                    </select>
                </div>

                <div class="flex items-center space-x-2 w-full sm:w-auto justify-end">
                    <a href="{{ route('shipments.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold text-xs py-2 px-4 rounded-xl transition">
                        Reset All
                    </a>
                    <button type="submit" class="bg-matcha-600 hover:bg-matcha-700 text-white font-semibold text-xs py-2 px-6 rounded-xl shadow-sm transition">
                        Apply Filters
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-matcha-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-xs text-slate-600">
                <thead class="bg-matcha-50/70 font-bold text-slate-700 uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-3.5 px-4">Shipment #</th>
                        <th class="py-3.5 px-4">Customer</th>
                        <th class="py-3.5 px-4">Carrier</th>
                        <th class="py-3.5 px-4">Origin & Destination</th>
                        <th class="py-3.5 px-4">Cargo & Weight</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">ETA & Delay</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($shipments as $s)
                        <tr class="hover:bg-matcha-50/30 transition">
                            <td class="py-3.5 px-4 font-bold text-slate-800">
                                <a href="{{ route('shipments.show', $s) }}" class="text-matcha-700 hover:underline">
                                    {{ $s->shipment_number }}
                                </a>
                                <div class="text-[10px] text-slate-400 font-normal">Created {{ $s->created_at->format('d M Y') }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-semibold text-slate-700">{{ $s->customer->name ?? '-' }}</span>
                                <div class="text-[10px] text-slate-400">{{ $s->customer->email ?? '' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-semibold text-slate-700">{{ $s->carrier->name ?? '-' }}</span>
                                <div class="text-[10px] text-slate-400">Code: {{ $s->carrier->code ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="text-slate-700 font-semibold">{{ $s->origin->name ?? '-' }}</div>
                                <div class="text-slate-400 text-[10px]">&darr; {{ $s->destination->name ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="truncate block max-w-xs">{{ $s->cargo_type }}</span>
                                <span class="text-[10px] text-slate-400">{{ $s->weight ? number_format($s->weight) . ' kg' : '-' }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold
                                    @if($s->current_status === 'DELIVERED') bg-matcha-100 text-matcha-800 border border-matcha-300
                                    @elseif($s->current_status === 'IN_TRANSIT') bg-blue-100 text-blue-800 border border-blue-200
                                    @elseif($s->current_status === 'CUSTOMS_HOLD') bg-red-100 text-red-800 border border-red-200
                                    @elseif($s->current_status === 'BOOKED') bg-indigo-100 text-indigo-800 border border-indigo-200
                                    @else bg-slate-100 text-slate-800 border border-slate-200 @endif">
                                    {{ $s->current_status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($s->expected_arrival)
                                    <div>{{ $s->expected_arrival->format('d M Y H:i') }}</div>
                                    @if($s->current_status !== 'DELIVERED' && $s->expected_arrival->lt(now()))
                                        <span class="inline-flex items-center text-[10px] text-rose-600 font-bold">
                                            Delayed by {{ round(now()->diffInMinutes($s->expected_arrival)/60, 1) }}h
                                        </span>
                                    @else
                                        <span class="text-[10px] text-matcha-700 font-semibold">On Schedule</span>
                                    @endif
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-1">
                                <a href="{{ route('shipments.show', $s) }}" class="inline-flex items-center px-2.5 py-1 bg-matcha-50 hover:bg-matcha-100 text-matcha-800 font-semibold rounded-lg text-xs border border-matcha-300 transition">
                                    Details
                                </a>
                                @if(Auth::user()->canManageShipments())
                                    <a href="{{ route('shipments.edit', $s) }}" class="inline-flex items-center px-2 py-1 bg-slate-50 hover:bg-slate-100 text-slate-600 font-semibold rounded-lg text-xs border border-slate-300 transition">
                                        Edit
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                No shipments found matching your search criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-4 border-t border-matcha-200">
            {{ $shipments->links() }}
        </div>
    </div>
</div>
@endsection
