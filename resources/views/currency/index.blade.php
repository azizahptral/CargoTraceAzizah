@extends('layouts.app')

@section('title', 'Southeast Asia Currency Converter')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">Southeast Asia Currency Converter</h2>
            <p class="text-xs text-slate-500 mt-1">Live exchange rates information tool for regional logistics, freight estimates, and terminal tariff comparison.</p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-matcha-100 text-matcha-900 border border-matcha-300">
                Data Source: {{ $data['source'] }}
            </span>
        </div>
    </div>
@endsection

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    
    <!-- Top Grid: Interactive Calculator + Live Table -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Converter Form Card -->
        <div class="bg-white rounded-3xl border border-matcha-200 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="border-b border-matcha-100 pb-4">
                <h3 class="text-base font-extrabold text-slate-900">Exchange Calculator</h3>
                <p class="text-xs text-slate-500 mt-1">Convert logistics quotes between regional ASEAN currencies</p>
            </div>

            <form method="GET" action="{{ route('currency.index') }}" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Amount to Convert</label>
                    <input type="number" step="0.01" name="amount" value="{{ $amount }}" required
                           class="w-full text-sm font-bold rounded-2xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500 px-4 py-2.5">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">From Currency</label>
                        <select name="from" class="w-full text-xs font-semibold rounded-2xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500 py-2.5">
                            @foreach($data['rates'] as $cur => $val)
                                <option value="{{ $cur }}" {{ $from === $cur ? 'selected' : '' }}>{{ $cur }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">To Currency</label>
                        <select name="to" class="w-full text-xs font-semibold rounded-2xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500 py-2.5">
                            @foreach($data['rates'] as $cur => $val)
                                <option value="{{ $cur }}" {{ $to === $cur ? 'selected' : '' }}>{{ $cur }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit" class="w-full py-3 px-4 bg-matcha-600 hover:bg-matcha-700 text-white font-bold text-xs rounded-2xl shadow-md shadow-matcha-600/30 transition">
                    Calculate Conversion
                </button>
            </form>

            <!-- Conversion Result Display -->
            <div class="p-5 rounded-2xl bg-matcha-50/70 border border-matcha-300 space-y-1 text-center">
                <span class="text-[11px] font-bold uppercase tracking-wider text-matcha-800">Converted Estimate</span>
                <div class="text-3xl font-black text-slate-900">
                    {{ number_format($result, 2) }} <span class="text-matcha-700 text-xl">{{ $to }}</span>
                </div>
                <p class="text-[11px] text-slate-500">
                    {{ number_format($amount, 2) }} {{ $from }} = {{ number_format($result, 2) }} {{ $to }}
                </p>
            </div>
        </div>

        <!-- Live Exchange Rates Table (vs USD) -->
        <div class="bg-white rounded-3xl border border-matcha-200 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="border-b border-matcha-100 pb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">ASEAN Currency Benchmarks</h3>
                    <p class="text-xs text-slate-500 mt-1">Base rate per 1 USD (Updated {{ $data['updated_at'] }})</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-xs divide-y divide-slate-100">
                    <thead>
                        <tr class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="py-2.5">Currency</th>
                            <th class="py-2.5">Country / Region</th>
                            <th class="py-2.5 text-right">Rate per 1 USD</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-semibold text-slate-700">
                        <tr>
                            <td class="py-3 font-bold text-slate-900">IDR</td>
                            <td class="py-3 text-slate-500">Indonesia (Rupiah)</td>
                            <td class="py-3 text-right font-mono text-matcha-800 font-bold">Rp {{ number_format($data['rates']['IDR'], 2) }}</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-bold text-slate-900">SGD</td>
                            <td class="py-3 text-slate-500">Singapore (Dollar)</td>
                            <td class="py-3 text-right font-mono text-matcha-800 font-bold">S$ {{ number_format($data['rates']['SGD'], 4) }}</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-bold text-slate-900">MYR</td>
                            <td class="py-3 text-slate-500">Malaysia (Ringgit)</td>
                            <td class="py-3 text-right font-mono text-matcha-800 font-bold">RM {{ number_format($data['rates']['MYR'], 4) }}</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-bold text-slate-900">THB</td>
                            <td class="py-3 text-slate-500">Thailand (Baht)</td>
                            <td class="py-3 text-right font-mono text-matcha-800 font-bold">฿ {{ number_format($data['rates']['THB'], 2) }}</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-bold text-slate-900">VND</td>
                            <td class="py-3 text-slate-500">Vietnam (Dong)</td>
                            <td class="py-3 text-right font-mono text-matcha-800 font-bold">₫ {{ number_format($data['rates']['VND'], 2) }}</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-bold text-slate-900">PHP</td>
                            <td class="py-3 text-slate-500">Philippines (Peso)</td>
                            <td class="py-3 text-right font-mono text-matcha-800 font-bold">₱ {{ number_format($data['rates']['PHP'], 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="p-3 rounded-xl bg-slate-50 text-[11px] text-slate-500 text-center">
                ℹ️ Informational utility tool for shipment port billing references only.
            </div>
        </div>

    </div>
</div>
@endsection
