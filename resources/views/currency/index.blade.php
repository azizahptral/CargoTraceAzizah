@extends('layouts.app')

@section('title', 'Southeast Asia Currency & Regional Weather')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">Southeast Asia Currency &amp; Regional Weather</h2>
            <p class="text-xs text-slate-500 mt-1">Live exchange rates &amp; on-demand ASEAN country/port temperature ping monitor for all CargoTrace users.</p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-matcha-100 text-matcha-900 border border-matcha-300">
                Currency Source: {{ $data['source'] }}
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

        <!-- Live Exchange Rates Table (vs USD) + Synced Suhu Column -->
        <div class="bg-white rounded-3xl border border-matcha-200 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="border-b border-matcha-100 pb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">ASEAN Currency Benchmarks</h3>
                    <p class="text-xs text-slate-500 mt-1">Base rate per 1 USD (Updated {{ $data['updated_at'] }})</p>
                </div>
                <button type="button" onclick="pingAllRegions()"
                        class="inline-flex items-center justify-center px-3 py-1.5 rounded-xl text-[11px] font-bold bg-matcha-100 hover:bg-matcha-200 text-matcha-900 border border-matcha-300 transition">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    Ping Suhu Negara
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-xs divide-y divide-slate-100">
                    <thead>
                        <tr class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="py-2.5">Currency</th>
                            <th class="py-2.5">Country / Region</th>
                            <th class="py-2.5 text-right">Rate per 1 USD</th>
                            <th class="py-2.5 text-right">Suhu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-semibold text-slate-700">
                        <tr>
                            <td class="py-3 font-bold text-slate-900">IDR</td>
                            <td class="py-3 text-slate-500">Indonesia (Rupiah)</td>
                            <td class="py-3 text-right font-mono text-matcha-800 font-bold">Rp {{ number_format($data['rates']['IDR'], 2) }}</td>
                            <td class="py-3 text-right font-mono font-bold text-slate-400" id="table-temp-ID">-- °C</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-bold text-slate-900">SGD</td>
                            <td class="py-3 text-slate-500">Singapore (Dollar)</td>
                            <td class="py-3 text-right font-mono text-matcha-800 font-bold">S$ {{ number_format($data['rates']['SGD'], 4) }}</td>
                            <td class="py-3 text-right font-mono font-bold text-slate-400" id="table-temp-SG">-- °C</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-bold text-slate-900">MYR</td>
                            <td class="py-3 text-slate-500">Malaysia (Ringgit)</td>
                            <td class="py-3 text-right font-mono text-matcha-800 font-bold">RM {{ number_format($data['rates']['MYR'], 4) }}</td>
                            <td class="py-3 text-right font-mono font-bold text-slate-400" id="table-temp-MY">-- °C</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-bold text-slate-900">THB</td>
                            <td class="py-3 text-slate-500">Thailand (Baht)</td>
                            <td class="py-3 text-right font-mono text-matcha-800 font-bold">฿ {{ number_format($data['rates']['THB'], 2) }}</td>
                            <td class="py-3 text-right font-mono font-bold text-slate-400" id="table-temp-TH">-- °C</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-bold text-slate-900">VND</td>
                            <td class="py-3 text-slate-500">Vietnam (Dong)</td>
                            <td class="py-3 text-right font-mono text-matcha-800 font-bold">₫ {{ number_format($data['rates']['VND'], 2) }}</td>
                            <td class="py-3 text-right font-mono font-bold text-slate-400" id="table-temp-VN">-- °C</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-bold text-slate-900">PHP</td>
                            <td class="py-3 text-slate-500">Philippines (Peso)</td>
                            <td class="py-3 text-right font-mono text-matcha-800 font-bold">₱ {{ number_format($data['rates']['PHP'], 2) }}</td>
                            <td class="py-3 text-right font-mono font-bold text-slate-400" id="table-temp-PH">-- °C</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="p-3 rounded-xl bg-slate-50 text-[11px] text-slate-500 text-center">
                ℹ️ Informational utility tool for shipment port billing &amp; regional weather references.
            </div>
        </div>

    </div>

    <!-- Regional Country & Port Temperature Ping Monitor (Manual Trigger) -->
    <div class="bg-white rounded-3xl border border-matcha-200 shadow-sm p-6 sm:p-8 space-y-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-matcha-100 pb-5">
            <div>
                <div class="flex items-center space-x-2">
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Monitor Suhu Negara &amp; Daerah ASEAN</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-matcha-100 text-matcha-800 border border-matcha-200">
                        Manual Ping
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Data suhu tidak diambil otomatis saat halaman dibuka. Tekan tombol <strong>Ping &amp; Refresh Suhu</strong> untuk mengambil suhu terbaru.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <span id="weather-global-status" class="text-[11px] font-semibold text-slate-400">
                    Menunggu tombol ping ditekan
                </span>
                <button type="button" id="btn-ping-all" onclick="pingAllRegions()"
                        class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-matcha-600 hover:bg-matcha-700 text-white font-bold text-xs shadow-md shadow-matcha-600/25 transition disabled:opacity-60">
                    <svg id="icon-ping-all" class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    <span id="label-ping-all">Ping &amp; Refresh Semua Suhu</span>
                </button>
            </div>
        </div>

        <!-- 6 ASEAN Country Weather Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($weatherRegions as $key => $region)
                <div id="weather-card-{{ $key }}" class="rounded-2xl border border-matcha-200 bg-matcha-50/30 p-4 flex flex-col justify-between space-y-4 transition">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-extrabold text-slate-900">{{ $region['country'] }}</span>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-white text-matcha-800 border border-matcha-200">{{ $region['currency'] }}</span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-0.5">{{ $region['region'] }}</p>
                        </div>
                        <span id="weather-badge-{{ $key }}" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">
                            Idle
                        </span>
                    </div>

                    <div class="flex items-end justify-between">
                        <div>
                            <div id="weather-temp-{{ $key }}" class="text-2xl sm:text-3xl font-black text-slate-400 tracking-tight">
                                -- °C
                            </div>
                            <p id="weather-desc-{{ $key }}" class="text-[11px] text-slate-500 mt-1">
                                Tekan tombol Ping untuk cek suhu
                            </p>
                        </div>

                        <button type="button" id="btn-ping-{{ $key }}" onclick="pingRegion('{{ $key }}')"
                                class="px-3 py-1.5 rounded-xl text-[11px] font-bold bg-white hover:bg-matcha-100 text-matcha-800 border border-matcha-300 shadow-2xs transition shrink-0">
                            Ping Suhu
                        </button>
                    </div>

                    <div class="pt-2 border-t border-matcha-100 flex items-center justify-between text-[10px] text-slate-400">
                        <span id="weather-pingms-{{ $key }}">Ping: - ms</span>
                        <span id="weather-time-{{ $key }}">Belum dicek</span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Specific Port / Area Temperature Ping Lookup -->
        @if($locations->isNotEmpty())
            <div class="rounded-2xl border border-matcha-200 bg-slate-50/70 p-4 sm:p-5 space-y-4">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                    <div>
                        <h4 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Cek Suhu Daerah / Pelabuhan Spesifik</h4>
                        <p class="text-[11px] text-slate-500 mt-0.5">Pilih pelabuhan atau daerah yang terdaftar di sistem lalu tekan tombol Ping untuk melihat suhunya.</p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full lg:w-auto">
                        <select id="location-ping-select" class="text-xs font-semibold rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500 py-2 px-3 sm:min-w-[260px]">
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}">
                                    {{ $loc->name }} ({{ $loc->city ? $loc->city . ', ' : '' }}{{ $loc->country }})
                                </option>
                            @endforeach
                        </select>
                        <button type="button" id="btn-ping-location" onclick="pingSelectedLocation()"
                                class="px-4 py-2 rounded-xl bg-matcha-700 hover:bg-matcha-800 text-white font-bold text-xs transition shrink-0">
                            Ping Daerah Ini
                        </button>
                    </div>
                </div>

                <!-- Dynamic Result Box for Selected Port/Area -->
                <div id="location-ping-result" class="hidden rounded-xl bg-white border border-matcha-300 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <div class="flex items-center space-x-2">
                            <span id="loc-res-title" class="text-sm font-extrabold text-slate-900"></span>
                            <span id="loc-res-badge" class="px-2 py-0.5 rounded-full text-[10px] font-bold"></span>
                        </div>
                        <p id="loc-res-meta" class="text-[11px] text-slate-500 mt-0.5"></p>
                    </div>
                    <div class="flex items-center space-x-5">
                        <div class="text-right">
                            <div id="loc-res-temp" class="text-2xl font-black text-matcha-800"></div>
                            <div id="loc-res-cond" class="text-[11px] font-semibold text-slate-600"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
    const weatherPingUrl = @json(route('currency.weather-ping'));
    const regionKeys = @json(array_keys($weatherRegions));

    function setCardLoading(key, isLoading) {
        const btn = document.getElementById(`btn-ping-${key}`);
        const badge = document.getElementById(`weather-badge-${key}`);
        if (btn) {
            btn.disabled = isLoading;
            btn.textContent = isLoading ? 'Pinging...' : 'Ping Suhu';
        }
        if (badge && isLoading) {
            badge.className = 'px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800';
            badge.textContent = 'Pinging...';
        }
    }

    async function pingRegion(key) {
        setCardLoading(key, true);
        try {
            const response = await fetch(`${weatherPingUrl}?region=${encodeURIComponent(key)}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) throw new Error('HTTP ' + response.status);
            const payload = await response.json();

            const tempEl = document.getElementById(`weather-temp-${key}`);
            const descEl = document.getElementById(`weather-desc-${key}`);
            const badgeEl = document.getElementById(`weather-badge-${key}`);
            const pingEl = document.getElementById(`weather-pingms-${key}`);
            const timeEl = document.getElementById(`weather-time-${key}`);
            const tableTempEl = document.getElementById(`table-temp-${key}`);

            if (tempEl) {
                tempEl.className = 'text-2xl sm:text-3xl font-black text-slate-900 tracking-tight';
                tempEl.textContent = payload.temperature;
            }
            if (tableTempEl) {
                tableTempEl.className = 'py-3 text-right font-mono font-bold text-matcha-800';
                tableTempEl.textContent = payload.temperature;
            }
            if (descEl) {
                descEl.textContent = `${payload.condition || 'Cerah'} • Angin ${payload.windspeed}`;
            }
            if (badgeEl) {
                const isLive = payload.status === 'OK';
                badgeEl.className = isLive
                    ? 'px-2 py-0.5 rounded-full text-[10px] font-bold bg-matcha-200 text-matcha-900'
                    : 'px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800';
                badgeEl.textContent = isLive ? 'LIVE' : 'FALLBACK';
            }
            if (pingEl) {
                pingEl.textContent = `Ping: ${payload.ping_ms ?? 0} ms`;
            }
            if (timeEl) {
                timeEl.textContent = `Update ${payload.checked_at || ''}`;
            }
        } catch (err) {
            const badgeEl = document.getElementById(`weather-badge-${key}`);
            const descEl = document.getElementById(`weather-desc-${key}`);
            if (badgeEl) {
                badgeEl.className = 'px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700';
                badgeEl.textContent = 'Error';
            }
            if (descEl) {
                descEl.textContent = 'Gagal melakukan ping suhu. Coba lagi.';
            }
        } finally {
            setCardLoading(key, false);
        }
    }

    async function pingAllRegions() {
        const btnAll = document.getElementById('btn-ping-all');
        const labelAll = document.getElementById('label-ping-all');
        const iconAll = document.getElementById('icon-ping-all');
        const statusEl = document.getElementById('weather-global-status');

        if (btnAll) btnAll.disabled = true;
        if (labelAll) labelAll.textContent = 'Sedang Ping Semua Negara...';
        if (iconAll) iconAll.classList.add('animate-spin');
        if (statusEl) statusEl.textContent = 'Mengirim ping ke API cuaca...';

        await Promise.all(regionKeys.map((key) => pingRegion(key)));

        if (btnAll) btnAll.disabled = false;
        if (labelAll) labelAll.textContent = 'Ping & Refresh Semua Suhu';
        if (iconAll) iconAll.classList.remove('animate-spin');
        if (statusEl) {
            const now = new Date();
            statusEl.className = 'text-[11px] font-semibold text-matcha-700';
            statusEl.textContent = 'Terakhir di-ping pukul ' + now.toLocaleTimeString('id-ID');
        }
    }

    async function pingSelectedLocation() {
        const select = document.getElementById('location-ping-select');
        const btn = document.getElementById('btn-ping-location');
        const resultBox = document.getElementById('location-ping-result');
        if (!select || !select.value) return;

        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Pinging...';
        }

        try {
            const response = await fetch(`${weatherPingUrl}?location_id=${encodeURIComponent(select.value)}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) throw new Error('HTTP ' + response.status);
            const payload = await response.json();

            document.getElementById('loc-res-title').textContent = `${payload.region} (${payload.country})`;
            const badge = document.getElementById('loc-res-badge');
            const isLive = payload.status === 'OK';
            badge.className = isLive
                ? 'px-2 py-0.5 rounded-full text-[10px] font-bold bg-matcha-200 text-matcha-900'
                : 'px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800';
            badge.textContent = isLive ? 'LIVE' : 'FALLBACK';

            document.getElementById('loc-res-meta').textContent =
                `Koordinat: ${payload.latitude}, ${payload.longitude} • Ping: ${payload.ping_ms ?? 0} ms • Update ${payload.checked_at}`;
            document.getElementById('loc-res-temp').textContent = payload.temperature;
            document.getElementById('loc-res-cond').textContent = `${payload.condition} • Angin ${payload.windspeed}`;

            resultBox.classList.remove('hidden');
        } catch (err) {
            alert('Gagal mengambil data suhu daerah tersebut. Silakan coba lagi.');
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.textContent = 'Ping Daerah Ini';
            }
        }
    }
</script>
@endsection
