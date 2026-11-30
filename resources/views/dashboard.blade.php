@extends('layouts.app')

@section('title', 'Control Tower & Shipment Overview')

@section('header')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">
                {{ __('Control Tower Dashboard') }}
            </h2>
            <p class="text-xs text-slate-500 mt-1">Real-time Southeast Asia maritime corridors, deterministic delay KPIs, and operational exceptions.</p>
        </div>
        <div class="flex items-center space-x-2">
            @if(Auth::user()->canManageShipments())
                <a href="{{ route('reports.export') }}" class="inline-flex items-center px-3.5 py-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-xl shadow-xs transition">
                    <svg class="w-4 h-4 mr-1.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Export CSV
                </a>
                <a href="{{ route('shipments.create') }}" class="inline-flex items-center px-3.5 py-2 bg-matcha-600 hover:bg-matcha-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    New Shipment
                </a>
            @endif
        </div>
    </div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    
    <!-- Top KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
        <!-- Total Shipments -->
        <div class="bg-white p-5 rounded-2xl border border-matcha-200 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Tracked</p>
                    <h3 class="text-3xl font-extrabold text-slate-800 mt-1">{{ $totalShipments }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-matcha-100 flex items-center justify-center text-matcha-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
            </div>
            <div class="mt-3 text-[11px] text-slate-500">Overall cargo records in system</div>
        </div>

        <!-- In Transit -->
        <div class="bg-white p-5 rounded-2xl border border-matcha-200 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">In Transit</p>
                    <h3 class="text-3xl font-extrabold text-blue-600 mt-1">{{ $inTransit }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
            </div>
            <div class="mt-3 text-[11px] text-blue-600 font-medium">Currently on sea/transit corridors</div>
        </div>

        <!-- Delivered -->
        <div class="bg-white p-5 rounded-2xl border border-matcha-200 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Delivered</p>
                    <h3 class="text-3xl font-extrabold text-matcha-700 mt-1">{{ $delivered }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-matcha-100 flex items-center justify-center text-matcha-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div class="mt-3 text-[11px] text-matcha-700 font-medium">Successfully completed journeys</div>
        </div>

        <!-- Delayed -->
        <div class="bg-white p-5 rounded-2xl border border-matcha-200 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Delayed Active</p>
                    <h3 class="text-3xl font-extrabold text-amber-600 mt-1">{{ $delayedCount }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div class="mt-3 text-[11px] text-amber-600 font-medium">ETA exceeded expected schedule</div>
        </div>

        <!-- Open Exceptions -->
        <div class="bg-white p-5 rounded-2xl border border-matcha-200 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Exceptions</p>
                    <h3 class="text-3xl font-extrabold text-rose-600 mt-1">{{ $openExceptions }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-rose-50 flex items-center justify-center text-rose-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
            </div>
            <div class="mt-3 text-[11px] text-rose-600 font-medium">Customs / Weather / Damage holds</div>
        </div>
    </div>

    <!-- Advanced Control Tower Operational Metrics Bar -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white p-5 rounded-2xl border border-matcha-200 shadow-sm">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">KPI 1 &bull; On-Time Delivery Rate</div>
            <div class="mt-2 flex items-baseline space-x-2">
                <span class="text-3xl font-black text-matcha-700">{{ $onTimeDeliveryRate }}%</span>
                <span class="text-xs text-slate-500">of completed consignments</span>
            </div>
            <div class="w-full bg-slate-100 h-2 rounded-full mt-3 overflow-hidden">
                <div class="bg-matcha-600 h-full rounded-full" style="width: {{ min(100, $onTimeDeliveryRate) }}%"></div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-matcha-200 shadow-sm">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">KPI 2 &bull; Avg Delay Duration</div>
            <div class="mt-2 flex items-baseline space-x-2">
                <span class="text-3xl font-black text-amber-600">{{ $avgDelayDuration }}h</span>
                <span class="text-xs text-slate-500">per delayed consignment</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Calculated from ETA vs Expected Arrival SLA.</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-matcha-200 shadow-sm">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">KPI 3 &bull; Exception Resolution Time</div>
            <div class="mt-2 flex items-baseline space-x-2">
                <span class="text-3xl font-black text-blue-600">{{ $avgResolutionTime }}h</span>
                <span class="text-xs text-slate-500">average turnaround</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">From detection timestamp to resolved state.</p>
        </div>
    </div>

    <!-- Charts & Analytics Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Status Distribution Chart -->
        <div class="bg-white p-6 rounded-2xl border border-matcha-200 shadow-sm flex flex-col justify-between">
            <div>
                <h4 class="font-bold text-slate-800 text-base">Shipment Status Distribution</h4>
                <p class="text-xs text-slate-500 mt-1">Live breakdown of cargo lifecycle stages</p>
            </div>
            <div class="py-4 flex justify-center items-center h-64">
                <canvas id="statusChart"></canvas>
            </div>
            <div class="border-t border-slate-100 pt-3 text-xs text-slate-500 text-center">
                Refreshed dynamically from MySQL database records.
            </div>
        </div>

        <!-- Southeast Asia Shipments by Destination Country -->
        <div class="bg-white p-6 rounded-2xl border border-matcha-200 shadow-sm flex flex-col justify-between">
            <div>
                <h4 class="font-bold text-slate-800 text-base">Consignments by Destination Country</h4>
                <p class="text-xs text-slate-500 mt-1">Regional distribution across Southeast Asian hubs</p>
            </div>
            <div class="space-y-3 my-auto py-4">
                @forelse($countryBreakdown as $country => $cnt)
                    <div class="space-y-1">
                        <div class="flex items-center justify-between text-xs font-semibold">
                            <span class="text-slate-700">{{ $country }}</span>
                            <span class="text-matcha-800 font-bold">{{ $cnt }} shipments</span>
                        </div>
                        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-matcha-500 h-full rounded-full" style="width: {{ $totalShipments > 0 ? ($cnt / $totalShipments) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-slate-400 text-xs text-center py-6">No regional country data available.</p>
                @endforelse
            </div>
            <div class="border-t border-slate-100 pt-3 text-xs text-slate-500 text-center">
                Strict ASEAN Regional Route Validation Active.
            </div>
        </div>

        <!-- Active Exceptions & Alerts -->
        <div class="bg-white p-6 rounded-2xl border border-matcha-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <h4 class="font-bold text-slate-800 text-base">Critical Exceptions &amp; Alerts</h4>
                    <a href="{{ route('exceptions.index') }}" class="text-xs font-semibold text-matcha-700 hover:text-matcha-800">View All &rarr;</a>
                </div>
                <p class="text-xs text-slate-500 mt-1">Intervention required to avoid supply chain delay penalty.</p>
            </div>

            <div class="mt-4 divide-y divide-slate-100 overflow-y-auto max-h-64">
                @forelse($recentExceptions as $exc)
                    <div class="py-3 flex items-start justify-between">
                        <div class="space-y-1">
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold 
                                    @if($exc->severity === 'HIGH') bg-red-100 text-red-700 border border-red-200
                                    @elseif($exc->severity === 'MEDIUM') bg-amber-100 text-amber-700 border border-amber-200
                                    @else bg-blue-100 text-blue-700 border border-blue-200 @endif">
                                    {{ $exc->severity }}
                                </span>
                                <span class="font-bold text-sm text-slate-800">{{ str_replace('_', ' ', $exc->type) }}</span>
                            </div>
                            <p class="text-xs text-slate-600">{{ $exc->description }}</p>
                            <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="text-xs text-matcha-700 hover:underline font-semibold block">
                                Shipment: {{ $exc->shipment->shipment_number ?? '#' . $exc->shipment_id }}
                            </a>
                        </div>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full 
                            @if($exc->status === 'OPEN') bg-red-50 text-red-600 border border-red-200
                            @elseif($exc->status === 'INVESTIGATING') bg-amber-50 text-amber-600 border border-amber-200
                            @else bg-green-50 text-green-600 border border-green-200 @endif">
                            {{ $exc->status }}
                        </span>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 text-sm">
                        No active exceptions detected.
                    </div>
                @endforelse
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500 text-center">
                Configured: Low &le; 6h, Med &le; 24h, High &gt; 24h
            </div>
        </div>
    </div>

    <!-- Recent Shipments Table -->
    <div class="bg-white rounded-2xl border border-matcha-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-matcha-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h4 class="font-bold text-slate-800 text-base">Recent Shipments Activity</h4>
                <p class="text-xs text-slate-500">Overview of the latest Southeast Asian consignments and their milestones</p>
            </div>
            <a href="{{ route('shipments.index') }}" class="text-xs font-bold text-matcha-700 hover:text-matcha-800">
                Browse Complete Directory &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-xs text-slate-600">
                <thead class="bg-matcha-50/70 font-bold text-slate-700 uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-3 px-4">Shipment #</th>
                        <th class="py-3 px-4">Carrier</th>
                        <th class="py-3 px-4">Origin &rarr; Destination</th>
                        <th class="py-3 px-4">Cargo Type</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Schedule / Delay</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($recentShipments as $s)
                        <tr class="hover:bg-matcha-50/30 transition">
                            <td class="py-3.5 px-4 font-bold text-slate-800">
                                <a href="{{ route('shipments.show', $s) }}" class="text-matcha-700 hover:underline">
                                    {{ $s->shipment_number }}
                                </a>
                                <div class="text-[10px] text-slate-400 font-normal">Customer: {{ $s->customer->name ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-semibold text-slate-700">{{ $s->carrier->name ?? '-' }}</span>
                                <div class="text-[10px] text-slate-400">Code: {{ $s->carrier->code ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-700">{{ $s->origin->name ?? '-' }} ({{ $s->origin->country }})</div>
                                <div class="text-[10px] text-slate-400">&darr; to {{ $s->destination->name ?? '-' }} ({{ $s->destination->country }})</div>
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
                                @php
                                    $targetEta = $s->estimated_arrival ?? now();
                                    $isLate = ($s->current_status !== 'DELIVERED') && $s->expected_arrival && $targetEta->gt($s->expected_arrival);
                                @endphp
                                @if($s->expected_arrival)
                                    <div>ETA: {{ ($s->estimated_arrival ?? $s->expected_arrival)->format('d M Y') }}</div>
                                    @if($isLate)
                                        <span class="inline-flex items-center text-[10px] text-rose-600 font-bold">
                                            &bull; Delayed by {{ round($s->expected_arrival->diffInMinutes($targetEta)/60, 1) }}h
                                        </span>
                                    @else
                                        <span class="text-[10px] text-matcha-700 font-semibold">&bull; On schedule</span>
                                    @endif
                                @else
                                    <span class="text-slate-400">Not scheduled</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('shipments.show', $s) }}" class="inline-flex items-center px-2.5 py-1 bg-matcha-50 hover:bg-matcha-100 text-matcha-800 font-semibold rounded-lg text-xs border border-matcha-300 transition">
                                    View Live Track &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">
                                No shipments found in database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('statusChart').getContext('2d');
        const rawData = @json($statusCounts);
        
        const labels = Object.keys(rawData).length > 0 ? Object.keys(rawData) : ['No Data'];
        const values = Object.keys(rawData).length > 0 ? Object.values(rawData) : [1];

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: [
                        '#7eb675', // Matcha 400
                        '#467d3e', // Matcha 600
                        '#3b82f6', // Blue
                        '#f59e0b', // Amber
                        '#ef4444', // Red
                        '#8b5cf6', // Purple
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            font: {
                                size: 11
                            }
                        }
                    }
                },
                cutout: '70%'
            }
        });
    });
</script>
@endpush
