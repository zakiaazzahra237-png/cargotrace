@extends('layouts.app')

@section('title', 'Operational Dashboard')
@section('page_title', 'Global Shipment Visibility & Tracking')

@section('content')
<div class="space-y-6">
    <!-- Top KPI Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Total Shipments -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Consignments</span>
                <span class="p-1.5 rounded-lg bg-slate-100 text-slate-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-slate-900">{{ $totalShipments }}</div>
            <p class="text-[11px] text-slate-500 mt-1">Real-time database count</p>
        </div>

        <!-- In Transit -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">In Transit</span>
                <span class="p-1.5 rounded-lg bg-blue-50 text-blue-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-blue-600">{{ $inTransitCount }}</div>
            <p class="text-[11px] text-blue-600 mt-1">Active international voyages</p>
        </div>

        <!-- Delivered -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Delivered</span>
                <span class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-emerald-600">{{ $deliveredCount }}</div>
            <p class="text-[11px] text-emerald-600 mt-1">Port clearance completed</p>
        </div>

        <!-- Delayed -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Delayed</span>
                <span class="p-1.5 rounded-lg bg-amber-50 text-amber-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-amber-600">{{ $delayedCount }}</div>
            <p class="text-[11px] text-amber-600 mt-1">Exceeded standard SLA</p>
        </div>

        <!-- Open Exceptions -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs col-span-2 sm:col-span-1">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Active Exceptions</span>
                <span class="p-1.5 rounded-lg bg-rose-50 text-rose-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-rose-600">{{ $openExceptionsCount }}</div>
            <p class="text-[11px] text-rose-600 mt-1">Action required by ops</p>
        </div>
    </div>

    <!-- ACTIVE SHIPPING CORRIDORS SECTION -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5 pb-4 border-b border-slate-100">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                    <h2 class="text-base font-bold text-slate-900 uppercase tracking-wide">Active Maritime Shipping Corridors</h2>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Primary international trade lanes, SLA thresholds, and real-time corridor metrics.</p>
            </div>
            <span class="text-[11px] font-semibold text-slate-600 bg-slate-100 px-3 py-1 rounded-lg border border-slate-200">
                All Corridors Monitored
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($scenarios as $scenario)
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 flex flex-col justify-between space-y-3">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="px-2.5 py-1 rounded-md text-[11px] font-mono font-bold tracking-wider uppercase bg-slate-900 text-white">
                                {{ $scenario->route_code }}
                            </span>
                            <span class="text-xs font-bold text-slate-600 font-mono">Max SLA: {{ $scenario->delay_threshold_hours }}h</span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900 leading-tight mb-1">{{ $scenario->name }}</h3>
                        <p class="text-xs text-slate-500 line-clamp-2 mb-3">{{ $scenario->route_description }}</p>
                    </div>

                    <div class="pt-3 border-t border-slate-200/80 space-y-1.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Primary Risk Factor:</span>
                            <span class="font-semibold text-rose-700">{{ $scenario->primary_exception }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Key Performance Metric:</span>
                            <span class="font-semibold text-blue-600">{{ $scenario->target_kpi }}</span>
                        </div>
                        <div class="flex items-center justify-between pt-1 font-mono text-[11px]">
                            <span class="text-slate-500">Active Consignments:</span>
                            <span class="font-bold text-slate-900">{{ $scenario->shipments_count }} ({{ $scenario->delayed_shipments_count }} delayed)</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Charts & Analytics Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Status Distribution Chart -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs lg:col-span-1">
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wide mb-1">Fleet Lifecycle Status</h2>
            <p class="text-xs text-slate-500 mb-4">Consignments distribution across state machine</p>
            <div class="relative h-56 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 grid grid-cols-2 gap-2 text-xs">
                @foreach($statusDistribution as $st => $val)
                    <div class="flex items-center justify-between px-2.5 py-1.5 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 text-[11px] font-medium">{{ $st }}</span>
                        <span class="font-bold text-slate-900 font-mono">{{ $val }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Shipments Table -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wide">Recent Consignments</h2>
                    <p class="text-xs text-slate-500">Live voyage status and telemetry ETA</p>
                </div>
                <a href="{{ route('shipments.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition-colors">
                    View All &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-400 uppercase tracking-wider text-[10px]">
                            <th class="py-2.5 font-bold">Consignment #</th>
                            <th class="py-2.5 font-bold">Route</th>
                            <th class="py-2.5 font-bold">Carrier</th>
                            <th class="py-2.5 font-bold">Status</th>
                            <th class="py-2.5 font-bold">ETA / Delay</th>
                            <th class="py-2.5 font-bold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentShipments as $s)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3 font-mono font-bold text-slate-900">
                                    {{ $s->shipment_number }}
                                </td>
                                <td class="py-3 text-slate-600">
                                    <span class="font-semibold text-slate-800">{{ $s->origin->city }}</span> &rarr; <span class="font-semibold text-slate-800">{{ $s->destination->city }}</span>
                                </td>
                                <td class="py-3 text-slate-600">
                                    {{ $s->carrier->name }}
                                </td>
                                <td class="py-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                        @if($s->status === 'DELIVERED') bg-emerald-100 text-emerald-800
                                        @elseif($s->status === 'IN_TRANSIT') bg-blue-100 text-blue-800
                                        @elseif($s->status === 'PICKED_UP') bg-indigo-100 text-indigo-800
                                        @else bg-slate-100 text-slate-800 @endif">
                                        {{ $s->status }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    @if($s->is_delayed)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">
                                            +{{ $s->delay_hours }}h Delay
                                        </span>
                                    @else
                                        <span class="text-emerald-700 font-semibold text-[11px]">On Time</span>
                                    @endif
                                </td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('shipments.show', $s->id) }}"
                                        class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-900 hover:text-white text-[11px] font-semibold text-slate-700 transition-all">
                                        Inspect
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-400">No shipments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('statusChart').getContext('2d');
        const data = @json(array_values($statusDistribution));
        const labels = @json(array_keys($statusDistribution));

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: [
                        '#94A3B8', // CREATED
                        '#64748B', // BOOKED
                        '#3B82F6', // PICKED_UP
                        '#0284C7', // IN_TRANSIT
                        '#10B981'  // DELIVERED
                    ],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 10,
                            font: { size: 10, family: "'Plus Jakarta Sans', sans-serif" },
                            color: '#475569'
                        }
                    }
                },
                cutout: '70%'
            }
        });
    });
</script>
@endpush
