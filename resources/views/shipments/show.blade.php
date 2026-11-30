@extends('layouts.app')

@section('title', 'Shipment ' . $shipment->shipment_number)

@section('header')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('shipments.index') }}" class="text-xs font-bold text-matcha-700 hover:underline">&larr; Back to Shipments</a>
                <span class="text-slate-300">&bull;</span>
                <span class="text-xs text-slate-500">Ref: {{ $shipment->shipment_number }}</span>
            </div>
            <h2 class="font-extrabold text-2xl text-slate-800 leading-tight mt-1 flex items-center space-x-3">
                <span>{{ $shipment->shipment_number }}</span>
                <span class="px-3 py-1 rounded-full text-xs font-bold
                    @if($shipment->current_status === 'DELIVERED') bg-matcha-100 text-matcha-800 border border-matcha-300
                    @elseif($shipment->current_status === 'IN_TRANSIT') bg-blue-100 text-blue-800 border border-blue-200
                    @elseif($shipment->current_status === 'CUSTOMS_HOLD') bg-red-100 text-red-800 border border-red-200
                    @elseif($shipment->current_status === 'BOOKED') bg-indigo-100 text-indigo-800 border border-indigo-200
                    @else bg-slate-100 text-slate-800 border border-slate-200 @endif">
                    {{ $shipment->current_status }}
                </span>
            </h2>
        </div>
        <div class="flex items-center space-x-2">
            <a href="{{ route('public.track', ['shipment_number' => $shipment->shipment_number]) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 bg-matcha-50 border border-matcha-300 hover:bg-matcha-100 text-matcha-800 text-xs font-semibold rounded-xl transition">
                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                Public View
            </a>
            @if(Auth::user()->canManageShipments())
                <a href="{{ route('shipments.edit', $shipment) }}" class="inline-flex items-center px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-xl shadow-xs transition">
                    Edit Details
                </a>
            @endif
            @if(Auth::user()->isAdmin())
                <form action="{{ route('shipments.destroy', $shipment) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this shipment?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-50 border border-red-200 hover:bg-red-100 text-red-600 text-xs font-semibold rounded-xl shadow-xs transition">
                        Delete
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- Top Status Banner & Delay Analysis -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Route & Carrier summary -->
        <div class="bg-white p-6 rounded-2xl border border-matcha-200 shadow-sm space-y-4">
            <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider text-matcha-700">Journey Overview (Southeast Asia)</h4>
            
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[10px] uppercase font-semibold text-slate-400">Origin Port</span>
                    <h5 class="font-extrabold text-base text-slate-800">{{ $shipment->origin->name ?? '-' }}</h5>
                    <p class="text-xs text-slate-500">{{ $shipment->origin->city }}, {{ $shipment->origin->country }}</p>
                </div>
                <div class="text-center px-3">
                    <svg class="w-6 h-6 text-matcha-600 mx-auto transform rotate-90 sm:rotate-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    <span class="text-[10px] text-slate-400 font-medium">ASEAN Feeder</span>
                </div>
                <div class="text-right">
                    <span class="text-[10px] uppercase font-semibold text-slate-400">Destination</span>
                    <h5 class="font-extrabold text-base text-slate-800">{{ $shipment->destination->name ?? '-' }}</h5>
                    <p class="text-xs text-slate-500">{{ $shipment->destination->city }}, {{ $shipment->destination->country }}</p>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-3 flex items-center justify-between text-xs">
                <span class="text-slate-500">Carrier: <strong class="text-slate-700">{{ $shipment->carrier->name }}</strong></span>
                <span class="text-slate-500">Customer: <strong class="text-slate-700">{{ $shipment->customer->name }}</strong></span>
            </div>
        </div>

        <!-- Schedule & Accurate Delay Engine (Expected vs Estimated Arrival) -->
        <div class="bg-white p-6 rounded-2xl border border-matcha-200 shadow-sm space-y-3">
            <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider text-matcha-700">Accurate ETA &amp; Delay Engine</h4>
            
            <div class="space-y-1.5 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-500">Expected Arrival (SLA):</span>
                    <span class="font-bold text-slate-800">{{ $shipment->expected_arrival ? $shipment->expected_arrival->format('d M Y H:i') : '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Estimated Arrival (ETA):</span>
                    <span class="font-bold text-slate-800">
                        {{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('d M Y H:i') : ($shipment->expected_arrival ? $shipment->expected_arrival->format('d M Y H:i') : '-') }}
                    </span>
                </div>
                @if($shipment->eta_change_reason)
                    <div class="text-[11px] text-slate-500 italic bg-slate-50 p-1.5 rounded-lg border border-slate-100">
                        Reason: {{ $shipment->eta_change_reason }}
                    </div>
                @endif
            </div>

            <!-- Delay evaluation box -->
            <div class="p-3 rounded-xl 
                @if($delayInfo['is_delayed']) bg-rose-50 border border-rose-200 text-rose-800
                @else bg-matcha-50 border border-matcha-200 text-matcha-900 @endif">
                <div class="flex items-center space-x-2">
                    <span class="font-bold text-xs uppercase">
                        {{ $delayInfo['is_delayed'] ? 'DELAY DETECTED (' . $delayInfo['severity'] . ')' : 'ON SCHEDULE' }}
                    </span>
                </div>
                <p class="text-[11px] mt-1">{{ $delayInfo['description'] }}</p>
            </div>
        </div>

        <!-- Destination Weather Integration (Open-Meteo) -->
        <div class="bg-white p-6 rounded-2xl border border-matcha-200 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider text-matcha-700">Destination Weather</h4>
                <span class="text-[10px] px-2 py-0.5 rounded bg-matcha-100 text-matcha-800 font-semibold">Live External API</span>
            </div>
            
            <div class="flex items-center justify-between py-2">
                <div>
                    <p class="text-3xl font-extrabold text-slate-800">{{ $weather['temperature'] ?? 'N/A' }}</p>
                    <p class="text-xs text-slate-500">{{ $shipment->destination->name }} ({{ $shipment->destination->country }})</p>
                </div>
                <div class="text-right text-xs text-slate-600 space-y-1">
                    <div>Windspeed: <strong>{{ $weather['windspeed'] ?? 'N/A' }}</strong></div>
                    <div>Source: <span class="text-matcha-700 font-semibold">Open-Meteo API</span></div>
                </div>
            </div>
            <div class="border-t border-slate-100 pt-2 text-[10px] text-slate-400">
                Advisory port berth wind and temperature conditions.
            </div>
        </div>
    </div>

    <!-- Complete Route Visualization (Origin, Checkpoints, & Destination) -->
    <div class="bg-white p-6 rounded-2xl border border-matcha-200 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h4 class="font-bold text-slate-800 text-base">Route Visualization: Origin &rarr; Waypoints &rarr; Destination</h4>
                <p class="text-xs text-slate-500">Connecting maritime corridor through Southeast Asian waters with latest checkpoint status.</p>
            </div>
            <div class="text-xs text-slate-400">
                Map data: &copy; OpenStreetMap contributors
            </div>
        </div>
        
        <div id="shipmentMap" class="w-full rounded-xl border border-slate-200 z-10" style="height: 380px; min-height: 380px;"></div>
    </div>

    <!-- Timeline & Events + Checkpoint Addition -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Milestone Timeline (2 cols) -->
        <div class="bg-white p-6 rounded-2xl border border-matcha-200 shadow-sm lg:col-span-2 space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="font-bold text-slate-800 text-base">Tracking Timeline (Immutable Audit Trail)</h4>
                    <p class="text-xs text-slate-500">Historical checkpoints are permanently retained; events are never overwritten.</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-matcha-100 text-matcha-800">
                    {{ $shipment->trackingEvents->count() }} Checkpoints
                </span>
            </div>

            <!-- Timeline List -->
            <div class="relative border-l-2 border-matcha-300 ml-3 space-y-6">
                @forelse($shipment->trackingEvents->sortBy('event_time') as $event)
                    <div class="ml-6 relative">
                        <!-- Bullet -->
                        <span class="absolute -left-[31px] top-1 flex h-4 w-4 rounded-full border-2 border-white 
                            @if($loop->last) bg-matcha-600 ring-4 ring-matcha-200 @else bg-slate-400 @endif">
                        </span>
                        
                        <div class="bg-matcha-50/40 p-4 rounded-xl border border-matcha-200/80">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                <span class="font-bold text-sm text-slate-800">{{ $event->status }} &bull; {{ $event->location_name ?? 'Checkpoint' }}</span>
                                <span class="text-xs font-semibold text-slate-500">{{ $event->event_time->format('d M Y, H:i') }}</span>
                            </div>
                            @if($event->description)
                                <p class="text-xs text-slate-600 mt-2">{{ $event->description }}</p>
                            @endif
                            <div class="mt-2 text-[10px] text-slate-400 flex items-center space-x-3">
                                @if($event->latitude && $event->longitude)
                                    <span>GPS: {{ $event->latitude }}, {{ $event->longitude }}</span>
                                @endif
                                <span>Recorded by: {{ $event->user->name ?? 'System' }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="ml-6 text-slate-400 text-xs py-4">
                        No tracking checkpoints recorded yet.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Add Tracking Event / Exceptions (1 col) -->
        <div class="space-y-6">
            @if(Auth::user()->canManageShipments() && !in_array($shipment->current_status, ['DELIVERED', 'CANCELLED']))
                <!-- Add Checkpoint Form with ETA Adjustment -->
                <div class="bg-white p-6 rounded-2xl border border-matcha-200 shadow-sm space-y-4">
                    <div>
                        <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider text-matcha-700">Add Tracking Checkpoint</h4>
                        <p class="text-xs text-slate-500">Record milestone &amp; update ETA if vessel is delayed</p>
                    </div>

                    <form method="POST" action="{{ route('tracking.store', $shipment) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">New Lifecycle Status</label>
                            <select name="status" required class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                                @if($shipment->current_status === 'CREATED')
                                    <option value="BOOKED">BOOKED</option>
                                    <option value="CANCELLED">CANCELLED</option>
                                @elseif($shipment->current_status === 'BOOKED')
                                    <option value="PICKED_UP">PICKED_UP</option>
                                    <option value="CANCELLED">CANCELLED</option>
                                @elseif($shipment->current_status === 'PICKED_UP')
                                    <option value="IN_TRANSIT">IN_TRANSIT</option>
                                @elseif($shipment->current_status === 'IN_TRANSIT')
                                    <option value="CUSTOMS_HOLD">CUSTOMS_HOLD</option>
                                    <option value="OUT_FOR_DELIVERY">OUT_FOR_DELIVERY</option>
                                    <option value="DELIVERED">DELIVERED</option>
                                @elseif($shipment->current_status === 'CUSTOMS_HOLD')
                                    <option value="IN_TRANSIT">IN_TRANSIT</option>
                                    <option value="DELIVERED">DELIVERED</option>
                                @elseif($shipment->current_status === 'OUT_FOR_DELIVERY')
                                    <option value="DELIVERED">DELIVERED</option>
                                @else
                                    <option value="{{ $shipment->current_status }}">{{ $shipment->current_status }}</option>
                                @endif
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Checkpoint Location Name</label>
                            <input type="text" name="location_name" required placeholder="e.g. Singapore PSA Anchorage" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Latitude</label>
                                <input type="number" step="0.000001" name="latitude" placeholder="1.2847" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Longitude</label>
                                <input type="number" step="0.000001" name="longitude" placeholder="103.8398" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Event Timestamp *</label>
                            <input type="datetime-local" name="event_time" value="{{ now()->format('Y-m-d\TH:i') }}" required class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                        </div>

                        <div class="pt-2 border-t border-slate-100">
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Update Estimated Arrival (ETA) (Optional)</label>
                            <input type="datetime-local" name="estimated_arrival" value="{{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('Y-m-d\TH:i') : '' }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Reason for ETA Change</label>
                            <input type="text" name="eta_change_reason" placeholder="e.g. Malacca Strait dense traffic queue (+8h)" class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Checkpoint Notes</label>
                            <textarea name="description" rows="2" placeholder="Customs clearance completed, vessel departed..." class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-matcha-600 hover:bg-matcha-700 text-white font-semibold text-xs py-2 px-4 rounded-xl shadow-sm transition">
                            Record Checkpoint
                        </button>
                    </form>
                </div>

                <!-- Report Exception Form -->
                <div class="bg-white p-6 rounded-2xl border border-matcha-200 shadow-sm space-y-4">
                    <div>
                        <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider text-rose-600">Raise Exception Incident</h4>
                        <p class="text-xs text-slate-500">Log customs holds, weather delays, damage, or misroutes</p>
                    </div>

                    <form method="POST" action="{{ route('exceptions.store', $shipment) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Exception Category</label>
                            <select name="type" required class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                                @foreach(\App\Services\ExceptionService::VALID_TYPES as $type)
                                    <option value="{{ $type }}">{{ str_replace('_', ' ', $type) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Severity</label>
                                <select name="severity" required class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                                    <option value="LOW">LOW</option>
                                    <option value="MEDIUM">MEDIUM</option>
                                    <option value="HIGH">HIGH</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                                <select name="status" required class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500">
                                    <option value="OPEN">OPEN</option>
                                    <option value="INVESTIGATING">INVESTIGATING</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Incident Cause</label>
                            <textarea name="description" required rows="2" placeholder="Cause of incident..." class="w-full text-xs rounded-xl border-slate-300 focus:border-matcha-500 focus:ring-matcha-500"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs py-2 px-4 rounded-xl shadow-sm transition">
                            Submit Exception
                        </button>
                    </form>
                </div>
            @endif

            <!-- Exceptions History list -->
            <div class="bg-white p-6 rounded-2xl border border-matcha-200 shadow-sm space-y-4">
                <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider text-matcha-700">Shipment Exceptions</h4>
                
                <div class="space-y-3">
                    @forelse($shipment->exceptions as $exc)
                        <div class="p-3 rounded-xl border border-slate-200 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-xs text-slate-800">{{ str_replace('_', ' ', $exc->type) }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold 
                                    @if($exc->status === 'RESOLVED') bg-green-100 text-green-700
                                    @elseif($exc->status === 'INVESTIGATING') bg-amber-100 text-amber-700
                                    @else bg-red-100 text-red-700 @endif">
                                    {{ $exc->status }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-600">{{ $exc->description }}</p>
                            <div class="text-[10px] text-slate-400">Detected: {{ $exc->detected_at->format('d M Y H:i') }}</div>
                            
                            @if(Auth::user()->canManageShipments() && $exc->status !== 'RESOLVED')
                                <form method="POST" action="{{ route('exceptions.update', $exc) }}" class="flex items-center space-x-2 pt-2 border-t border-slate-100">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="text-[11px] py-1 px-2 rounded border-slate-300">
                                        <option value="INVESTIGATING" {{ $exc->status === 'INVESTIGATING' ? 'selected' : '' }}>INVESTIGATING</option>
                                        <option value="RESOLVED">RESOLVED</option>
                                    </select>
                                    <button type="submit" class="px-2 py-1 bg-slate-800 text-white text-[11px] rounded font-semibold">Update</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-slate-400 text-xs">No exceptions recorded for this consignment.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Cargo Manifest & Items Table -->
    <div class="bg-white p-6 rounded-2xl border border-matcha-200 shadow-sm space-y-4">
        <h4 class="font-bold text-slate-800 text-base">Cargo Manifest &amp; Items</h4>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-xs text-slate-600">
                <thead class="bg-matcha-50/70 font-bold text-slate-700 uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="py-2.5 px-4">Item Name</th>
                        <th class="py-2.5 px-4">Description</th>
                        <th class="py-2.5 px-4">Quantity</th>
                        <th class="py-2.5 px-4">Weight (kg)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($shipment->items as $item)
                        <tr>
                            <td class="py-2.5 px-4 font-bold text-slate-800">{{ $item->item_name }}</td>
                            <td class="py-2.5 px-4 text-slate-500">{{ $item->description ?? '-' }}</td>
                            <td class="py-2.5 px-4">{{ $item->quantity }}</td>
                            <td class="py-2.5 px-4">{{ $item->weight ? number_format($item->weight, 2) : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-slate-400">Standard single container consignment.</td>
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
    (function initMap() {
        function run() {
            const container = document.getElementById('shipmentMap');
            if (!container || typeof L === 'undefined') return;

            const points = [];
            
            // Origin
            @if($shipment->origin && $shipment->origin->latitude && $shipment->origin->longitude)
                points.push({
                    lat: {{ $shipment->origin->latitude }},
                    lng: {{ $shipment->origin->longitude }},
                    label: 'Origin: {{ addslashes($shipment->origin->name) }} ({{ $shipment->origin->country }})',
                    isEndpoint: true
                });
            @endif

            // Historical Events
            @foreach($shipment->trackingEvents->sortBy('event_time') as $evt)
                @if($evt->latitude && $evt->longitude)
                    points.push({
                        lat: {{ $evt->latitude }},
                        lng: {{ $evt->longitude }},
                        label: 'Checkpoint: {{ addslashes($evt->status) }} at {{ addslashes($evt->location_name ?? "") }} ({{ $evt->event_time->format("d M H:i") }})',
                        isEndpoint: false
                    });
                @endif
            @endforeach

            // Destination
            @if($shipment->destination && $shipment->destination->latitude && $shipment->destination->longitude)
                points.push({
                    lat: {{ $shipment->destination->latitude }},
                    lng: {{ $shipment->destination->longitude }},
                    label: 'Destination: {{ addslashes($shipment->destination->name) }} ({{ $shipment->destination->country }})',
                    isEndpoint: true
                });
            @endif

            if (points.length > 0) {
                const map = L.map('shipmentMap').setView([points[0].lat, points[0].lng], 5);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 18,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(map);

                const latlngs = [];

                points.forEach((p, idx) => {
                    latlngs.push([p.lat, p.lng]);
                    const marker = L.marker([p.lat, p.lng]).addTo(map);
                    marker.bindPopup(`<strong>${p.label}</strong>`);
                    if (idx === points.length - 1) {
                        marker.openPopup();
                    }
                });

                if (latlngs.length > 1) {
                    const polyline = L.polyline(latlngs, {
                        color: '#467d3e', // Matcha Green
                        weight: 4,
                        opacity: 0.85,
                        dashArray: '6, 8'
                    }).addTo(map);

                    map.fitBounds(polyline.getBounds(), { padding: [40, 40] });
                }

                // Invalidate size in case of container render delays
                setTimeout(() => { map.invalidateSize(); }, 250);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', run);
        } else {
            run();
        }
    })();
</script>
@endpush
