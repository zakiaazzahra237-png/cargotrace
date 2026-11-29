@extends('layouts.app')

@section('title', 'Global Fleet Visibility Map')
@section('page_title', 'Global Fleet Visibility Map')

@section('content')
<div class="space-y-5">
    <!-- Header Title & Subtitle -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 border border-blue-200 flex items-center justify-center shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-slate-900 tracking-tight">Global Fleet Visibility Map</h2>
                    <p class="text-xs text-slate-500">Live geospatial tracking across active maritime corridors, transshipment hubs, and international arrival ports.</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <span class="text-xs text-slate-500 flex items-center gap-1.5 font-mono">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Auto-refresh (30s)</span>
            </span>
            <button type="button" onclick="refreshMapPositions()"
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-sm shadow-blue-500/20 transition-all">
                <svg id="refreshIcon" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                <span>Refresh Positions</span>
            </button>
        </div>
    </div>

    <!-- 4 Top KPI Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Consignments -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Consignments</span>
                <span id="stat-total" class="text-2xl font-extrabold text-slate-900 leading-none mt-1.5 block">{{ $totalCount }}</span>
            </div>
            <span class="text-xs text-slate-400 font-medium">Traced</span>
        </div>

        <!-- In Transit -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    <span>In Transit</span>
                </span>
                <span id="stat-intransit" class="text-2xl font-extrabold text-blue-600 leading-none mt-1.5 block">{{ $inTransitCount }}</span>
            </div>
            <span class="text-xs text-slate-400 font-medium">Moving</span>
        </div>

        <!-- Delayed -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span>Delayed</span>
                </span>
                <span id="stat-delayed" class="text-2xl font-extrabold text-amber-500 leading-none mt-1.5 block">{{ $delayedCount }}</span>
            </div>
            <span class="text-xs text-slate-400 font-medium">Behind ETA</span>
        </div>

        <!-- Exceptions -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    <span>Exceptions</span>
                </span>
                <span id="stat-exceptions" class="text-2xl font-extrabold text-rose-600 leading-none mt-1.5 block">{{ $exceptionsCount }}</span>
            </div>
            <span class="text-xs text-slate-400 font-medium">Active</span>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs space-y-3">
        <!-- Search Input -->
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <input type="text" id="mapSearchInput"
                placeholder="Cari pemindahan (cth: CT-2026-0010, armada/kapal/pesawat/truk, rute asal & tujuan, atau lokasi)..."
                class="w-full pl-10 pr-4 py-2.5 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all">
        </div>

        <!-- Filter Fleet Pills -->
        <div class="flex flex-wrap items-center justify-between gap-3 pt-1 border-t border-slate-100">
            <!-- Left: Fleet Status Filter -->
            <div class="flex flex-wrap items-center gap-1.5">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mr-1">Filter Fleet</span>
                
                <button type="button" onclick="setFleetFilter('ALL')" id="filter-btn-ALL"
                    class="filter-fleet-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#0F172A] text-white shadow-xs transition-all">
                    All ({{ $totalCount }})
                </button>

                <button type="button" onclick="setFleetFilter('IN_TRANSIT')" id="filter-btn-IN_TRANSIT"
                    class="filter-fleet-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all">
                    In Transit ({{ $inTransitCount }})
                </button>

                <button type="button" onclick="setFleetFilter('DELAYED')" id="filter-btn-DELAYED"
                    class="filter-fleet-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all">
                    Delayed ({{ $delayedCount }})
                </button>

                <button type="button" onclick="setFleetFilter('EXCEPTIONS')" id="filter-btn-EXCEPTIONS"
                    class="filter-fleet-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all">
                    With Exceptions ({{ $exceptionsCount }})
                </button>

                <button type="button" onclick="setFleetFilter('DELIVERED')" id="filter-btn-DELIVERED"
                    class="filter-fleet-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all">
                    Delivered ({{ $deliveredCount }})
                </button>
            </div>

            <!-- Right: Transport Mode Filter -->
            <div class="flex items-center gap-1">
                <button type="button" onclick="setModeFilter('ALL')" id="mode-btn-ALL"
                    class="filter-mode-btn px-2.5 py-1 rounded-md text-xs font-medium bg-slate-900 text-white transition-all">
                    Semua Moda
                </button>
                <button type="button" onclick="setModeFilter('OCEAN')" id="mode-btn-OCEAN"
                    class="filter-mode-btn px-2.5 py-1 rounded-md text-xs font-medium text-slate-600 hover:bg-slate-100 transition-all">
                    Laut
                </button>
                <button type="button" onclick="setModeFilter('AIR')" id="mode-btn-AIR"
                    class="filter-mode-btn px-2.5 py-1 rounded-md text-xs font-medium text-slate-600 hover:bg-slate-100 transition-all">
                    Udara
                </button>
                <button type="button" onclick="setModeFilter('LAND')" id="mode-btn-LAND"
                    class="filter-mode-btn px-2.5 py-1 rounded-md text-xs font-medium text-slate-600 hover:bg-slate-100 transition-all">
                    Darat
                </button>
            </div>
        </div>
    </div>

    <!-- Full-Width Satellite Map Container -->
    <div class="bg-white p-2 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden">
        <div id="satelliteMap" class="w-full h-[620px] rounded-xl z-10"></div>

        <!-- Floating Map Legend -->
        <div class="absolute bottom-6 left-6 z-20 bg-slate-900/90 backdrop-blur-md text-white p-3.5 rounded-xl border border-slate-700/60 shadow-lg text-xs space-y-2 pointer-events-auto">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Fleet Status Legend</span>
            <div class="grid grid-cols-2 gap-x-4 gap-y-1.5 text-[11px]">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-cyan-400 ring-4 ring-cyan-500/30"></span>
                    <span>Moving / Normal</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-amber-400 ring-4 ring-amber-500/30"></span>
                    <span>Delayed Transit</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-rose-500 ring-4 ring-rose-500/30"></span>
                    <span>Exception Hold</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-emerald-400 ring-4 ring-emerald-500/30"></span>
                    <span>Delivered Port</span>
                </div>
            </div>
        </div>

        <!-- Floating Result Badge -->
        <div class="absolute top-5 right-5 z-20 bg-slate-900/80 backdrop-blur-md text-white px-3 py-1.5 rounded-xl text-xs font-mono border border-slate-700 shadow-md">
            Showing <span id="visibleVesselsCount" class="font-bold text-cyan-400">{{ $totalCount }}</span> Active Units
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Pulsing glowing animation for satellite map markers */
@keyframes vesselPulse {
    0% {
        box-shadow: 0 0 0 0 rgba(6, 182, 212, 0.7);
    }
    70% {
        box-shadow: 0 0 0 14px rgba(6, 182, 212, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(6, 182, 212, 0);
    }
}

@keyframes delayedPulse {
    0% {
        box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7);
    }
    70% {
        box-shadow: 0 0 0 14px rgba(245, 158, 11, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(245, 158, 11, 0);
    }
}

@keyframes exceptionPulse {
    0% {
        box-shadow: 0 0 0 0 rgba(244, 63, 94, 0.8);
    }
    70% {
        box-shadow: 0 0 0 16px rgba(244, 63, 94, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(244, 63, 94, 0);
    }
}

.marker-vessel-moving {
    animation: vesselPulse 2s infinite;
}
.marker-vessel-delayed {
    animation: delayedPulse 1.8s infinite;
}
.marker-vessel-exception {
    animation: exceptionPulse 1.5s infinite;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rawShipments = @json($allShipments);

    // Initialize Map with Center on Southeast Asia (matching friend's laptop view)
    const map = L.map('satelliteMap', {
        center: [2.5, 108.5],
        zoom: 5,
        zoomControl: true,
        attributionControl: false
    });

    // 1. High-Resolution Esri World Imagery Satellite Tiles
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 18,
        subdomains: ['server', 'services']
    }).addTo(map);

    // 2. Clear Geographic Boundaries & City/Port Labels Overlay
    L.tileLayer('https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 18
    }).addTo(map);

    let activeFleetFilter = 'ALL';
    let activeModeFilter = 'ALL';
    let currentSearchTerm = '';
    let markersLayerGroup = L.layerGroup().addTo(map);
    let routesLayerGroup = L.layerGroup().addTo(map);

    // Render Markers Function
    function renderMap() {
        markersLayerGroup.clearLayers();
        routesLayerGroup.clearLayers();

        let visibleCount = 0;

        rawShipments.forEach(shipment => {
            // Apply Fleet Filter
            const isDelayed = shipment.is_delayed;
            const hasExceptions = shipment.exceptions && shipment.exceptions.some(e => e.status !== 'RESOLVED');
            const isDelivered = shipment.status === 'DELIVERED';
            const isInTransit = shipment.status === 'IN_TRANSIT' || shipment.status === 'PICKED_UP';

            if (activeFleetFilter === 'IN_TRANSIT' && !isInTransit) return;
            if (activeFleetFilter === 'DELAYED' && !isDelayed) return;
            if (activeFleetFilter === 'EXCEPTIONS' && !hasExceptions) return;
            if (activeFleetFilter === 'DELIVERED' && !isDelivered) return;

            // Apply Mode Filter
            const mode = shipment.carrier ? shipment.carrier.mode : 'OCEAN';
            if (activeModeFilter !== 'ALL') {
                if (activeModeFilter === 'OCEAN' && mode !== 'OCEAN') return;
                if (activeModeFilter === 'AIR' && mode !== 'AIR') return;
                if (activeModeFilter === 'LAND' && !['LAND', 'MULTIMODAL'].includes(mode)) return;
            }

            // Apply Search Filter
            if (currentSearchTerm) {
                const term = currentSearchTerm.toLowerCase();
                const matched = 
                    shipment.shipment_number.toLowerCase().includes(term) ||
                    (shipment.cargo_type && shipment.cargo_type.toLowerCase().includes(term)) ||
                    (shipment.origin && shipment.origin.city.toLowerCase().includes(term)) ||
                    (shipment.destination && shipment.destination.city.toLowerCase().includes(term)) ||
                    (shipment.carrier && shipment.carrier.name.toLowerCase().includes(term));
                if (!matched) return;
            }

            visibleCount++;

            // Calculate Position Coordinates
            const origLat = parseFloat(shipment.origin.latitude);
            const origLng = parseFloat(shipment.origin.longitude);
            const destLat = parseFloat(shipment.destination.latitude);
            const destLng = parseFloat(shipment.destination.longitude);

            let currLat = origLat;
            let currLng = origLng;

            if (shipment.latest_tracking_event && shipment.latest_tracking_event.latitude) {
                currLat = parseFloat(shipment.latest_tracking_event.latitude);
                currLng = parseFloat(shipment.latest_tracking_event.longitude);
            } else {
                currLat = origLat + (destLat - origLat) * 0.45;
                currLng = origLng + (destLng - origLng) * 0.45;
            }

            // Route Polylines
            const polyline = L.polyline([
                [origLat, origLng],
                [currLat, currLng],
                [destLat, destLng]
            ], {
                color: isDelayed ? '#F59E0B' : (hasExceptions ? '#F43F5E' : '#38BDF8'),
                weight: 2.5,
                dashArray: '5, 8',
                opacity: 0.65
            }).addTo(routesLayerGroup);

            // Origin Pin
            L.circleMarker([origLat, origLng], {
                radius: 4,
                fillColor: '#38BDF8',
                color: '#FFFFFF',
                weight: 1.5,
                fillOpacity: 1
            }).addTo(markersLayerGroup).bindTooltip(`${shipment.origin.city} (${shipment.origin.code})`, { permanent: false, direction: 'top' });

            // Destination Pin
            L.circleMarker([destLat, destLng], {
                radius: 4,
                fillColor: '#34D399',
                color: '#FFFFFF',
                weight: 1.5,
                fillOpacity: 1
            }).addTo(markersLayerGroup).bindTooltip(`${shipment.destination.city} (${shipment.destination.code})`, { permanent: false, direction: 'top' });

            // Glowing Vessel/Unit Icon Marker
            let pulseClass = 'marker-vessel-moving';
            let markerBg = '#06B6D4'; // cyan
            if (hasExceptions) {
                pulseClass = 'marker-vessel-exception';
                markerBg = '#F43F5E'; // rose red
            } else if (isDelayed) {
                pulseClass = 'marker-vessel-delayed';
                markerBg = '#F59E0B'; // amber
            } else if (isDelivered) {
                pulseClass = '';
                markerBg = '#10B981'; // emerald
            }

            const vesselIcon = L.divIcon({
                className: 'custom-vessel-pin',
                html: `
                    <div class="${pulseClass}" style="
                        width: 26px;
                        height: 26px;
                        background-color: ${markerBg};
                        border: 3px solid #FFFFFF;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: #FFFFFF;
                        box-shadow: 0 4px 10px rgba(0,0,0,0.5);
                    ">
                        <svg style="width: 13px; height: 13px;" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/>
                        </svg>
                    </div>
                `,
                iconSize: [26, 26],
                iconAnchor: [13, 13],
                popupAnchor: [0, -14]
            });

            const marker = L.marker([currLat, currLng], { icon: vesselIcon }).addTo(markersLayerGroup);

            // High-Tech Pop-up Card
            const popupHtml = `
                <div style="font-family: 'Plus Jakarta Sans', system-ui, sans-serif; width: 260px; padding: 2px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <span style="font-family: monospace; font-weight: 800; font-size: 13px; color: #0F172A;">
                            ${shipment.shipment_number}
                        </span>
                        <span style="font-size: 10px; font-weight: 700; padding: 2px 6px; border-radius: 4px; background: #0F172A; color: #FFFFFF;">
                            ${shipment.status}
                        </span>
                    </div>

                    <div style="font-size: 12px; color: #334155; margin-bottom: 6px; font-weight: 600;">
                        ${shipment.origin.city} &rarr; ${shipment.destination.city}
                    </div>

                    <div style="font-size: 11px; color: #64748B; margin-bottom: 4px;">
                        <b>Carrier:</b> ${shipment.carrier ? shipment.carrier.name : '-'}
                    </div>

                    <div style="font-size: 11px; color: #64748B; margin-bottom: 6px;">
                        <b>Cargo:</b> ${shipment.cargo_type} (${Number(shipment.total_weight_kg).toLocaleString()} kg)
                    </div>

                    ${isDelayed ? `
                        <div style="font-size: 11px; font-weight: bold; color: #B45309; background: #FEF3C7; padding: 3px 6px; border-radius: 4px; margin-bottom: 8px;">
                            Delay: +${shipment.delay_hours}h (${shipment.delay_severity})
                        </div>
                    ` : ''}

                    <div style="border-top: 1px solid #E2E8F0; padding-top: 8px; margin-top: 6px; text-align: right;">
                        <a href="/shipments/${shipment.id}" style="display: inline-block; background: #2563EB; color: #FFFFFF; font-size: 11px; font-weight: bold; padding: 5px 12px; border-radius: 6px; text-decoration: none;">
                            Inspect Consignment &rarr;
                        </a>
                    </div>
                </div>
            `;
            marker.bindPopup(popupHtml);
        });

        document.getElementById('visibleVesselsCount').textContent = visibleCount;
    }

    // Filter Buttons Handler
    window.setFleetFilter = function (filter) {
        activeFleetFilter = filter;
        document.querySelectorAll('.filter-fleet-btn').forEach(btn => {
            btn.className = 'filter-fleet-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all';
        });
        const activeBtn = document.getElementById('filter-btn-' + filter);
        if (activeBtn) {
            activeBtn.className = 'filter-fleet-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#0F172A] text-white shadow-xs transition-all';
        }
        renderMap();
    };

    window.setModeFilter = function (mode) {
        activeModeFilter = mode;
        document.querySelectorAll('.filter-mode-btn').forEach(btn => {
            btn.className = 'filter-mode-btn px-2.5 py-1 rounded-md text-xs font-medium text-slate-600 hover:bg-slate-100 transition-all';
        });
        const activeBtn = document.getElementById('mode-btn-' + mode);
        if (activeBtn) {
            activeBtn.className = 'filter-mode-btn px-2.5 py-1 rounded-md text-xs font-medium bg-slate-900 text-white transition-all';
        }
        renderMap();
    };

    // Search input handler
    const searchInput = document.getElementById('mapSearchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function (e) {
            currentSearchTerm = e.target.value.trim();
            renderMap();
        });
    }

    // Refresh Positions Animation
    window.refreshMapPositions = function () {
        const icon = document.getElementById('refreshIcon');
        if (icon) icon.classList.add('animate-spin');
        map.flyTo([2.5, 108.5], 5, { duration: 1.2 });
        setTimeout(() => {
            renderMap();
            if (icon) icon.classList.remove('animate-spin');
        }, 1200);
    };

    // Initial render
    renderMap();
});
</script>
@endpush
