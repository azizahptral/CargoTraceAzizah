@extends('layouts.app')

@section('title', 'Edit Shipment ' . $shipment->shipment_number)

@section('header')
    <div class="flex items-center space-x-3">
        <a href="{{ route('shipments.show', $shipment) }}" class="text-xs font-bold text-matcha-700 hover:underline">&larr; Back to Shipment</a>
        <span class="text-slate-300">&bull;</span>
        <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">Edit Shipment {{ $shipment->shipment_number }}</h2>
    </div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-matcha-200 shadow-sm">
        <form method="POST" action="{{ route('shipments.update', $shipment) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Carrier Line *</label>
                    <select name="carrier_id" required class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                        @foreach($carriers as $c)
                            <option value="{{ $c->id }}" {{ old('carrier_id', $shipment->carrier_id) == $c->id ? 'selected' : '' }}>
                                {{ $c->name }} ({{ $c->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Cargo Type / Commodity *</label>
                    <input type="text" name="cargo_type" value="{{ old('cargo_type', $shipment->cargo_type) }}" required class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Origin Port (Southeast Asia) *</label>
                    <select name="origin_id" required class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('origin_id', $shipment->origin_id) == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Destination Port (Southeast Asia) *</label>
                    <select name="destination_id" required class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('destination_id', $shipment->destination_id) == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Gross Weight (kg)</label>
                    <input type="number" step="0.01" name="weight" value="{{ old('weight', $shipment->weight) }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Volume (CBM)</label>
                    <input type="number" step="0.01" name="volume" value="{{ old('volume', $shipment->volume) }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Expected Departure</label>
                    <input type="datetime-local" name="expected_departure" value="{{ old('expected_departure', $shipment->expected_departure ? $shipment->expected_departure->format('Y-m-d\TH:i') : '') }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Expected Arrival (SLA)</label>
                    <input type="datetime-local" name="expected_arrival" value="{{ old('expected_arrival', $shipment->expected_arrival ? $shipment->expected_arrival->format('Y-m-d\TH:i') : '') }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Estimated Arrival (ETA)</label>
                    <input type="datetime-local" name="estimated_arrival" value="{{ old('estimated_arrival', $shipment->estimated_arrival ? $shipment->estimated_arrival->format('Y-m-d\TH:i') : '') }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Reason for ETA Change</label>
                    <input type="text" name="eta_change_reason" value="{{ old('eta_change_reason', $shipment->eta_change_reason) }}" placeholder="e.g. Typhoon / Berth queue" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-6 border-t border-slate-100">
                <a href="{{ route('shipments.show', $shipment) }}" class="px-4 py-2 border border-slate-300 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-matcha-600 hover:bg-matcha-700 text-white rounded-xl text-xs font-bold shadow-sm transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
