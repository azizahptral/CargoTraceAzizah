@extends('layouts.app')

@section('title', 'Register New Consignment')

@section('header')
    <div class="flex items-center space-x-3">
        <a href="{{ route('shipments.index') }}" class="text-xs font-bold text-matcha-700 hover:underline">&larr; Back</a>
        <span class="text-slate-300">&bull;</span>
        <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">Register New Consignment (Southeast Asia)</h2>
    </div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-matcha-200 shadow-sm">
        <form method="POST" action="{{ route('shipments.store') }}" class="space-y-6">
            @csrf

            <div class="border-b border-matcha-100 pb-4">
                <h3 class="text-base font-bold text-slate-800">1. Customer & Carrier Information</h3>
                <p class="text-xs text-slate-500 mt-1">Assign authorized consignee and logistics transport line</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Customer / Consignee *</label>
                    <select name="customer_id" required class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                        <option value="">Select Customer</option>
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}" {{ old('customer_id') == $cust->id ? 'selected' : '' }}>
                                {{ $cust->name }} ({{ $cust->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Carrier Line *</label>
                    <select name="carrier_id" required class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                        <option value="">Select Carrier</option>
                        @foreach($carriers as $c)
                            <option value="{{ $c->id }}" {{ old('carrier_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }} ({{ $c->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="border-b border-matcha-100 pb-4 pt-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-800">2. Origin & Destination Route (Southeast Asia)</h3>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-matcha-100 text-matcha-800">Enforced Regional ASEAN Ports</span>
                </div>
                <p class="text-xs text-slate-500 mt-1">Both origin and destination ports must be located within Southeast Asia (Indonesia, Singapore, Malaysia, Thailand, Vietnam, etc.).</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Origin Port / Terminal *</label>
                    <select name="origin_id" required class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                        <option value="">Select Origin</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('origin_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Destination Port / Terminal *</label>
                    <select name="destination_id" required class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                        <option value="">Select Destination</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('destination_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="border-b border-matcha-100 pb-4 pt-4">
                <h3 class="text-base font-bold text-slate-800">3. Cargo Details & Schedule (SLA &amp; Estimated ETA)</h3>
                <p class="text-xs text-slate-500 mt-1">Cargo classification, SLA schedule, and initial estimated arrival</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-3">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Cargo Type / Commodity *</label>
                    <input type="text" name="cargo_type" value="{{ old('cargo_type') }}" required placeholder="e.g. EV Lithium Battery Cells, Robusta Coffee" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Gross Weight (kg)</label>
                    <input type="number" step="0.01" name="weight" value="{{ old('weight') }}" placeholder="12500.00" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Volume (CBM)</label>
                    <input type="number" step="0.01" name="volume" value="{{ old('volume') }}" placeholder="45.00" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Primary Item Manifest</label>
                    <input type="text" name="items[0][item_name]" value="{{ old('items.0.item_name', 'Standard Container Unit') }}" required class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                    <input type="hidden" name="items[0][quantity]" value="1">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Expected Departure (ETD)</label>
                    <input type="datetime-local" name="expected_departure" value="{{ old('expected_departure', now()->format('Y-m-d\TH:i')) }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Expected Arrival (SLA) *</label>
                    <input type="datetime-local" name="expected_arrival" value="{{ old('expected_arrival', now()->addDays(3)->format('Y-m-d\TH:i')) }}" required class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Estimated Arrival (ETA)</label>
                    <input type="datetime-local" name="estimated_arrival" value="{{ old('estimated_arrival', now()->addDays(3)->format('Y-m-d\TH:i')) }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-6 border-t border-slate-100">
                <a href="{{ route('shipments.index') }}" class="px-4 py-2 border border-slate-300 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-matcha-600 hover:bg-matcha-700 text-white rounded-xl text-xs font-bold shadow-sm transition">
                    Register Consignment
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
