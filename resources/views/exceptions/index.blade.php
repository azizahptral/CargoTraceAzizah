@extends('layouts.app')

@section('title', 'Shipment Exceptions & Incident Management')

@section('header')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">
                {{ __('Exceptions & Delay Management') }}
            </h2>
            <p class="text-xs text-slate-500 mt-1">Resolution workflow for customs holds, weather delays, damages, and documentation issues.</p>
        </div>
    </div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <!-- Filter Card -->
    <div class="bg-white p-5 rounded-2xl border border-matcha-200 shadow-sm flex items-center justify-between">
        <div class="flex items-center space-x-2">
            <span class="text-xs font-bold text-slate-600">Filter Status:</span>
            <a href="{{ route('exceptions.index') }}" class="px-3 py-1 text-xs rounded-xl font-semibold {{ empty($status) ? 'bg-matcha-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">All</a>
            <a href="{{ route('exceptions.index', ['status' => 'OPEN']) }}" class="px-3 py-1 text-xs rounded-xl font-semibold {{ $status === 'OPEN' ? 'bg-matcha-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">OPEN</a>
            <a href="{{ route('exceptions.index', ['status' => 'INVESTIGATING']) }}" class="px-3 py-1 text-xs rounded-xl font-semibold {{ $status === 'INVESTIGATING' ? 'bg-matcha-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">INVESTIGATING</a>
            <a href="{{ route('exceptions.index', ['status' => 'RESOLVED']) }}" class="px-3 py-1 text-xs rounded-xl font-semibold {{ $status === 'RESOLVED' ? 'bg-matcha-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">RESOLVED</a>
        </div>
    </div>

    <!-- Exceptions List Table -->
    <div class="bg-white rounded-2xl border border-matcha-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-xs text-slate-600">
                <thead class="bg-matcha-50/70 font-bold text-slate-700 uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-3.5 px-4">Shipment #</th>
                        <th class="py-3.5 px-4">Exception Category</th>
                        <th class="py-3.5 px-4">Severity</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Description</th>
                        <th class="py-3.5 px-4">Detected At</th>
                        <th class="py-3.5 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($exceptions as $exc)
                        <tr class="hover:bg-matcha-50/30 transition">
                            <td class="py-3.5 px-4 font-bold text-slate-800">
                                <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="text-matcha-700 hover:underline">
                                    {{ $exc->shipment->shipment_number ?? '#' . $exc->shipment_id }}
                                </a>
                                <div class="text-[10px] text-slate-400 font-normal">Customer: {{ $exc->shipment->customer->name ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-800">
                                {{ str_replace('_', ' ', $exc->type) }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold 
                                    @if($exc->severity === 'HIGH') bg-red-100 text-red-700 border border-red-200
                                    @elseif($exc->severity === 'MEDIUM') bg-amber-100 text-amber-700 border border-amber-200
                                    @else bg-blue-100 text-blue-700 border border-blue-200 @endif">
                                    {{ $exc->severity }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold
                                    @if($exc->status === 'RESOLVED') bg-matcha-100 text-matcha-800 border border-matcha-300
                                    @elseif($exc->status === 'INVESTIGATING') bg-amber-100 text-amber-800 border border-amber-200
                                    @else bg-red-100 text-red-800 border border-red-200 @endif">
                                    {{ $exc->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 max-w-sm truncate text-slate-600">
                                {{ $exc->description }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-500">
                                {{ $exc->detected_at->format('d M Y, H:i') }}
                                @if($exc->resolved_at)
                                    <div class="text-[10px] text-matcha-700 font-semibold">Resolved: {{ $exc->resolved_at->format('d M H:i') }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                @if(Auth::user()->canManageShipments() && $exc->status !== 'RESOLVED')
                                    <form method="POST" action="{{ route('exceptions.update', $exc) }}" class="inline-flex items-center space-x-1">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="RESOLVED">
                                        <button type="submit" class="px-2.5 py-1 bg-matcha-600 hover:bg-matcha-700 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                                            Mark Resolved
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="text-xs text-matcha-700 hover:underline">View</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                No exceptions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-matcha-200">
            {{ $exceptions->links() }}
        </div>
    </div>
</div>
@endsection
