@extends('layouts.app')

@section('title', 'Live Tracking & Map')
@section('page_title', 'Live Cargo Tracking & Geospatial Map')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-[#4A342A]">Active Fleet & Consignment Tracking</h2>
            <p class="text-xs text-[#7D5A44]">Real-time geospatial tracking of active international sea and multimodal cargo legs.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-[#D7C9B8] text-xs font-bold text-[#4A342A]">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>{{ $activeShipments->count() }} Vessels In Transit</span>
            </span>
        </div>
    </div>

    <!-- Map & List Layout Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Interactive Leaflet Map (2 Columns) -->
        <div class="lg:col-span-2 ct-card bg-white p-3 border border-[#D7C9B8] flex flex-col">
            <div id="trackingMap" class="w-full h-[520px] rounded-xl z-10 border border-[#D7C9B8]/70"></div>
            <div class="p-3 text-[11px] text-[#7D5A44] flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-blue-500 inline-block"></span> Origin Port</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span> Destination Port</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span> Current Position</span>
                </div>
                <span>Click markers or list items for live consignment info</span>
            </div>
        </div>

        <!-- Active Consignments Sidebar (1 Column) -->
        <div class="space-y-3">
            <h3 class="text-xs font-bold text-[#7D5A44] uppercase tracking-wider">Active Cargo In Transit</h3>

            <div class="space-y-3 max-h-[550px] overflow-y-auto pr-1">
                @forelse($activeShipments as $shipment)
                    <div onclick="focusShipment({{ $shipment->id }})"
                        id="shipment-card-{{ $shipment->id }}"
                        class="ct-card bg-white p-4 border border-[#D7C9B8] hover:border-[#4A342A] cursor-pointer transition-all space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-mono font-bold text-xs text-[#4A342A]">{{ $shipment->shipment_number }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                @if($shipment->status === 'IN_TRANSIT') bg-blue-100 text-blue-800 border border-blue-300
                                @else bg-indigo-100 text-indigo-800 border border-indigo-300 @endif">
                                {{ $shipment->status }}
                            </span>
                        </div>

                        <div class="text-xs font-semibold text-[#4A342A] flex items-center gap-1">
                            <span>{{ $shipment->origin->city }}</span>
                            <span class="text-[#B2967D]">&rarr;</span>
                            <span>{{ $shipment->destination->city }}</span>
                        </div>

                        <p class="text-[11px] text-[#7D5A44] truncate">{{ $shipment->cargo_type }}</p>

                        <div class="pt-2 border-t border-[#D7C9B8]/50 flex items-center justify-between text-[11px]">
                            <span class="text-[#7D5A44] font-medium">{{ $shipment->carrier->name }}</span>
                            @if($shipment->is_delayed)
                                <span class="font-bold text-amber-700">+{{ $shipment->delay_hours }}h Delay</span>
                            @else
                                <span class="text-emerald-700 font-semibold">On Schedule</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="ct-card bg-white p-8 text-center text-xs text-[#7D5A44] border border-[#D7C9B8]">
                        No active shipments in transit right now.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Initialize map
    const map = L.map('trackingMap').setView([10, 60], 3);

    // OpenStreetMap tiles with custom warm filter styling
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 18,
    }).addTo(map);

    const shipmentsData = @json($activeShipments);
    const markersMap = {};

    shipmentsData.forEach(shipment => {
        const originLat = parseFloat(shipment.origin.latitude);
        const originLng = parseFloat(shipment.origin.longitude);
        const destLat = parseFloat(shipment.destination.latitude);
        const destLng = parseFloat(shipment.destination.longitude);

        let currLat = originLat;
        let currLng = originLng;

        if (shipment.latest_tracking_event && shipment.latest_tracking_event.latitude) {
            currLat = parseFloat(shipment.latest_tracking_event.latitude);
            currLng = parseFloat(shipment.latest_tracking_event.longitude);
        } else {
            // Midpoint approximation if intermediate lat/lng not set
            currLat = (originLat + destLat) / 2;
            currLng = (originLng + destLng) / 2;
        }

        // Draw Polyline Route
        const routeLine = L.polyline([
            [originLat, originLng],
            [currLat, currLng],
            [destLat, destLng]
        ], {
            color: shipment.is_delayed ? '#B45309' : '#B2967D',
            weight: 3,
            dashArray: '6, 8',
            opacity: 0.8
        }).addTo(map);

        // Origin Marker
        L.circleMarker([originLat, originLng], {
            radius: 6,
            fillColor: '#3B82F6',
            color: '#1D4ED8',
            weight: 2,
            opacity: 1,
            fillOpacity: 0.9
        }).addTo(map).bindPopup(`<b>Origin:</b> ${shipment.origin.name}<br>${shipment.origin.city}, ${shipment.origin.country_name}`);

        // Destination Marker
        L.circleMarker([destLat, destLng], {
            radius: 6,
            fillColor: '#10B981',
            color: '#047857',
            weight: 2,
            opacity: 1,
            fillOpacity: 0.9
        }).addTo(map).bindPopup(`<b>Destination:</b> ${shipment.destination.name}<br>${shipment.destination.city}, ${shipment.destination.country_name}`);

        // Vessel / Active Location Pin Marker
        const currentMarker = L.circleMarker([currLat, currLng], {
            radius: 9,
            fillColor: shipment.is_delayed ? '#F59E0B' : '#4A342A',
            color: '#FFFFFF',
            weight: 3,
            opacity: 1,
            fillOpacity: 1
        }).addTo(map);

        const popupContent = `
            <div style="font-family: inherit; font-size: 12px; line-height: 1.4;">
                <div style="font-weight: bold; font-size: 13px; color: #4A342A; margin-bottom: 2px;">
                    ${shipment.shipment_number}
                </div>
                <div style="color: #7D5A44; margin-bottom: 6px;">
                    <b>Route:</b> ${shipment.origin.city} &rarr; ${shipment.destination.city}
                </div>
                <div style="color: #7D5A44; margin-bottom: 6px;">
                    <b>Carrier:</b> ${shipment.carrier.name}
                </div>
                <div style="color: #7D5A44; margin-bottom: 8px;">
                    <b>Status:</b> ${shipment.status} ${shipment.is_delayed ? '<span style="color:#B45309; font-weight:bold;">(' + shipment.delay_hours + 'h delay)</span>' : ''}
                </div>
                <a href="/shipments/${shipment.id}" style="display: inline-block; background-color: #4A342A; color: #FFFFFF; padding: 4px 10px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 11px;">
                    View Full Details &rarr;
                </a>
            </div>
        `;
        currentMarker.bindPopup(popupContent);

        markersMap[shipment.id] = { marker: currentMarker, lat: currLat, lng: currLng };
    });

    window.focusShipment = function(id) {
        if (markersMap[id]) {
            map.flyTo([markersMap[id].lat, markersMap[id].lng], 6, { duration: 1.5 });
            markersMap[id].marker.openPopup();
        }
    };
});
</script>
@endpush
