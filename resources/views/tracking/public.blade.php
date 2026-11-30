<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Public Consignment Tracking - CargoTrace</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Leaflet Map CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAF8] text-slate-800 min-h-full flex flex-col justify-between">
    <!-- Navbar -->
    <header class="border-b border-matcha-200/80 bg-white/90 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center space-x-3">
                <img src="{{ asset('images/logo.png') }}" alt="CargoTrace Logo" class="h-10 w-auto object-contain">
                <div>
                    <h1 class="text-xl font-extrabold text-slate-900 tracking-tight leading-none">Cargo<span class="text-matcha-600">Trace</span></h1>
                    <span class="text-[10px] font-bold text-matcha-700 tracking-wider uppercase">Public Visibility Portal</span>
                </div>
            </a>

            <div class="flex items-center space-x-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-xl bg-matcha-600 hover:bg-matcha-700 text-white text-xs font-bold transition">
                        Control Tower &rarr;
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                        Staff Sign In
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1 py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Tracking Search Box -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-matcha-200 shadow-sm text-center space-y-4">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-matcha-100 text-matcha-900 text-xs font-bold">
                    <span>Southeast Asia Maritime Tracking</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Track Your Consignment</h2>
                <p class="text-xs text-slate-500 max-w-md mx-auto">
                    Enter your Bill of Lading or CargoTrace Reference Number to view real-time transit milestones, status progression, and live vessel route.
                </p>

                <form method="GET" action="{{ route('public.track') }}" class="max-w-lg mx-auto flex gap-2 pt-2">
                    <input type="text" name="shipment_number" value="{{ $queryNumber }}" required placeholder="e.g. CGT-SEA-JKT-PKG-001"
                           class="flex-1 text-sm rounded-2xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500 px-4 py-3">
                    <button type="submit" class="bg-matcha-600 hover:bg-matcha-700 text-white font-bold text-xs sm:text-sm px-6 py-3 rounded-2xl shadow-md shadow-matcha-600/30 transition">
                        Track Now
                    </button>
                </form>

                <div class="text-[11px] text-slate-400">
                    Sample reference numbers: <a href="{{ route('public.track', ['shipment_number' => 'CGT-SEA-JKT-PKG-001']) }}" class="text-matcha-700 underline font-semibold">CGT-SEA-JKT-PKG-001</a>, <a href="{{ route('public.track', ['shipment_number' => 'CGT-SEA-SBY-SGP-002']) }}" class="text-matcha-700 underline font-semibold">CGT-SEA-SBY-SGP-002</a>
                </div>
            </div>

            <!-- Tracking Result Details -->
            @if(!empty($queryNumber))
                @if($shipment)
                    <div class="bg-white rounded-3xl border border-matcha-200 shadow-sm overflow-hidden p-6 sm:p-8 space-y-6">
                        <!-- Top Header -->
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-6 border-b border-matcha-100 gap-3">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-matcha-700">Consignment Number</span>
                                <h3 class="text-2xl font-extrabold text-slate-900">{{ $shipment->shipment_number }}</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Carrier: <strong class="text-slate-700">{{ $shipment->carrier->name }} ({{ $shipment->carrier->code }})</strong></p>
                            </div>

                            <div>
                                <span class="px-4 py-1.5 rounded-full text-xs font-black
                                    @if($shipment->current_status === 'DELIVERED') bg-matcha-100 text-matcha-800 border border-matcha-300
                                    @elseif($shipment->current_status === 'IN_TRANSIT') bg-blue-100 text-blue-800 border border-blue-200
                                    @elseif($shipment->current_status === 'CUSTOMS_HOLD') bg-red-100 text-red-800 border border-red-200
                                    @else bg-slate-100 text-slate-800 border border-slate-200 @endif">
                                    {{ $shipment->current_status }}
                                </span>
                            </div>
                        </div>

                        <!-- Route & Schedule Cards -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="p-4 rounded-2xl bg-matcha-50/50 border border-matcha-200">
                                <span class="text-[10px] font-bold uppercase text-slate-400">Origin Port</span>
                                <h4 class="font-extrabold text-sm text-slate-800 mt-1">{{ $shipment->origin->name }}</h4>
                                <p class="text-xs text-slate-500">{{ $shipment->origin->city }}, {{ $shipment->origin->country }}</p>
                            </div>

                            <div class="p-4 rounded-2xl bg-matcha-50/50 border border-matcha-200">
                                <span class="text-[10px] font-bold uppercase text-slate-400">Destination Port</span>
                                <h4 class="font-extrabold text-sm text-slate-800 mt-1">{{ $shipment->destination->name }}</h4>
                                <p class="text-xs text-slate-500">{{ $shipment->destination->city }}, {{ $shipment->destination->country }}</p>
                            </div>

                            <div class="p-4 rounded-2xl bg-matcha-50/50 border border-matcha-200">
                                <span class="text-[10px] font-bold uppercase text-slate-400">Estimated Arrival (ETA)</span>
                                <h4 class="font-extrabold text-sm text-slate-800 mt-1">
                                    {{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('d M Y H:i') : ($shipment->expected_arrival ? $shipment->expected_arrival->format('d M Y H:i') : 'TBD') }}
                                </h4>
                                @if($delayInfo && $delayInfo['is_delayed'])
                                    <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded bg-amber-100 text-amber-800">
                                        Delayed (+{{ $delayInfo['delay_hours'] }}h)
                                    </span>
                                @else
                                    <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded bg-matcha-200 text-matcha-900">
                                        On Schedule
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Interactive Leaflet Map -->
                        <div class="space-y-2">
                            <h4 class="font-bold text-sm text-slate-800">Transit Route Map (Leaflet.js &amp; OpenStreetMap)</h4>
                            <div id="publicMap" class="w-full h-72 rounded-2xl border border-matcha-200 z-10"></div>
                        </div>

                        <!-- Chronological Milestones -->
                        <div class="space-y-4 pt-4 border-t border-slate-100">
                            <h4 class="font-bold text-sm text-slate-800">Milestone Audit Trail</h4>
                            <div class="relative border-l-2 border-matcha-300 ml-3 space-y-4">
                                @forelse($shipment->trackingEvents as $evt)
                                    <div class="ml-6 relative">
                                        <span class="absolute -left-[31px] top-1 flex h-4 w-4 rounded-full border-2 border-white 
                                            @if($loop->last) bg-matcha-600 ring-4 ring-matcha-200 @else bg-slate-400 @endif">
                                        </span>
                                        <div class="bg-matcha-50/40 p-3.5 rounded-xl border border-matcha-200/80">
                                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between text-xs gap-1">
                                                <span class="font-bold text-slate-800">{{ $evt->status }} &bull; {{ $evt->location_name ?? 'Checkpoint' }}</span>
                                                <span class="text-slate-500">{{ $evt->event_time->format('d M Y, H:i') }}</span>
                                            </div>
                                            @if($evt->description)
                                                <p class="text-xs text-slate-600 mt-1">{{ $evt->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="ml-6 text-xs text-slate-400">No checkpoints recorded yet.</div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Privacy notice -->
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-center text-[11px] text-slate-500">
                            🔒 Public Visibility View: Sensitive consignee identity and commercial invoicing details are masked for security.
                        </div>
                    </div>
                @else
                    <div class="bg-white p-8 rounded-3xl border border-red-200 shadow-sm text-center space-y-2">
                        <div class="w-12 h-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center mx-auto text-xl font-bold">!</div>
                        <h3 class="text-base font-bold text-slate-800">Shipment Reference Not Found</h3>
                        <p class="text-xs text-slate-500 max-w-md mx-auto">
                            No active Southeast Asian consignment record was found matching "<strong>{{ $queryNumber }}</strong>". Please double check your reference number or contact your logistics agent.
                        </p>
                    </div>
                @endif
            @endif

        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-matcha-200 bg-white py-6">
        <div class="max-w-6xl mx-auto px-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} CargoTrace &bull; Global &amp; Southeast Asian Shipment Visibility Platform
        </div>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    @if($shipment)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const points = [];
            @if($shipment->origin && $shipment->origin->latitude)
                points.push({ lat: {{ $shipment->origin->latitude }}, lng: {{ $shipment->origin->longitude }}, label: 'Origin: {{ addslashes($shipment->origin->name) }}' });
            @endif
            @foreach($shipment->trackingEvents as $evt)
                @if($evt->latitude && $evt->longitude)
                    points.push({ lat: {{ $evt->latitude }}, lng: {{ $evt->longitude }}, label: 'Checkpoint: {{ addslashes($evt->status) }} ({{ $evt->event_time->format("d M H:i") }})' });
                @endif
            @endforeach
            @if($shipment->destination && $shipment->destination->latitude)
                points.push({ lat: {{ $shipment->destination->latitude }}, lng: {{ $shipment->destination->longitude }}, label: 'Destination: {{ addslashes($shipment->destination->name) }}' });
            @endif

            if (points.length > 0) {
                const map = L.map('publicMap').setView([points[0].lat, points[0].lng], 4);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                const latlngs = [];
                points.forEach((p, idx) => {
                    latlngs.push([p.lat, p.lng]);
                    const marker = L.marker([p.lat, p.lng]).addTo(map);
                    marker.bindPopup(`<strong>${p.label}</strong>`);
                    if (idx === points.length - 1) marker.openPopup();
                });

                if (latlngs.length > 1) {
                    const polyline = L.polyline(latlngs, { color: '#467d3e', weight: 4, dashArray: '6, 8' }).addTo(map);
                    map.fitBounds(polyline.getBounds(), { padding: [30, 30] });
                }
            }
        });
    </script>
    @endif
</body>
</html>
