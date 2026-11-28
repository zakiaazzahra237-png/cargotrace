@extends('layouts.app')

@section('title', 'Operational Dashboard')
@section('page_title', 'Global Shipment Visibility & Tracking')

@section('content')
<div class="space-y-8">
    <!-- Top KPI Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Total Shipments -->
        <div class="ct-card p-5 bg-white border border-[#D7C9B8]">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-[#7D5A44] uppercase tracking-wider">Total Shipments</span>
                <span class="p-2 rounded-xl bg-[#F5F1EA] text-[#4A342A]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-[#4A342A]">{{ $totalShipments }}</div>
            <p class="text-[11px] text-[#7D5A44] mt-1">Real-time database count</p>
        </div>

        <!-- In Transit -->
        <div class="ct-card p-5 bg-white border border-[#D7C9B8]">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-[#7D5A44] uppercase tracking-wider">In Transit</span>
                <span class="p-2 rounded-xl bg-blue-50 text-blue-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-blue-900">{{ $inTransitCount }}</div>
            <p class="text-[11px] text-blue-600 mt-1">Active international legs</p>
        </div>

        <!-- Delivered -->
        <div class="ct-card p-5 bg-white border border-[#D7C9B8]">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-[#7D5A44] uppercase tracking-wider">Delivered</span>
                <span class="p-2 rounded-xl bg-emerald-50 text-emerald-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-emerald-900">{{ $deliveredCount }}</div>
            <p class="text-[11px] text-emerald-600 mt-1">Terminal status achieved</p>
        </div>

        <!-- Delayed -->
        <div class="ct-card p-5 bg-white border border-[#D7C9B8]">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-[#7D5A44] uppercase tracking-wider">Delayed</span>
                <span class="p-2 rounded-xl bg-amber-50 text-amber-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-amber-900">{{ $delayedCount }}</div>
            <p class="text-[11px] text-amber-700 mt-1">Beyond scenario threshold</p>
        </div>

        <!-- Open Exceptions -->
        <div class="ct-card p-5 bg-white border border-[#D7C9B8]">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-[#7D5A44] uppercase tracking-wider">Open Exceptions</span>
                <span class="p-2 rounded-xl bg-rose-50 text-rose-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-rose-900">{{ $openExceptionsCount }}</div>
            <p class="text-[11px] text-rose-600 mt-1">Requires ops intervention</p>
        </div>
    </div>

    <!-- 3 SCENARIOS ACTIVE KPI SECTION (Wajib UAS Poin 2) -->
    <div class="ct-card bg-white p-6 border border-[#D7C9B8]">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4 pb-4 border-b border-[#D7C9B8]/60">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#B2967D]"></span>
                    <h2 class="text-base font-bold text-[#4A342A] uppercase tracking-wide">Three Mandatory Shipping Scenarios</h2>
                </div>
                <p class="text-xs text-[#7D5A44] mt-0.5">Unified multi-scenario visibility engine operating simultaneously.</p>
            </div>
            <span class="text-[11px] font-semibold text-[#7D5A44] bg-[#F5F1EA] px-3 py-1 rounded-lg border border-[#D7C9B8]">
                All Scenarios Running in Parallel
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($scenarios as $scenario)
                <div class="p-4 rounded-xl border border-[#D7C9B8] bg-[#FAF8F5]/50 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold tracking-wider uppercase bg-[#4A342A] text-white">
                                {{ $scenario->scenario_key }}
                            </span>
                            <span class="text-xs font-bold text-[#7D5A44] font-mono">Max Delay: {{ $scenario->delay_threshold_hours }}h</span>
                        </div>
                        <h3 class="text-sm font-bold text-[#4A342A] leading-tight mb-1">{{ $scenario->name }}</h3>
                        <p class="text-xs text-[#7D5A44] line-clamp-2 mb-3">{{ $scenario->route_description }}</p>
                    </div>

                    <div class="pt-3 border-t border-[#D7C9B8]/50 space-y-1.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-[#7D5A44]">Primary Exception:</span>
                            <span class="font-semibold text-[#4A342A]">{{ $scenario->primary_exception }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#7D5A44]">Target KPI:</span>
                            <span class="font-semibold text-[#B2967D]">{{ $scenario->target_kpi }}</span>
                        </div>
                        <div class="flex items-center justify-between pt-1 font-mono text-[11px]">
                            <span class="text-[#7D5A44]">Active Shipments:</span>
                            <span class="font-bold text-[#4A342A]">{{ $scenario->shipments_count }} ({{ $scenario->delayed_shipments_count }} delayed)</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Charts & Analytics Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Status Distribution Chart -->
        <div class="ct-card bg-white p-6 border border-[#D7C9B8] lg:col-span-1">
            <h2 class="text-sm font-bold text-[#4A342A] uppercase tracking-wide mb-1">Shipment Lifecycle Status</h2>
            <p class="text-xs text-[#7D5A44] mb-4">Distribution across valid state machine</p>
            <div class="relative h-56 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
            <div class="mt-4 pt-3 border-t border-[#D7C9B8]/50 grid grid-cols-2 gap-2 text-xs">
                @foreach($statusDistribution as $st => $val)
                    <div class="flex items-center justify-between px-2 py-1 rounded bg-[#F5F1EA]">
                        <span class="text-[#7D5A44] text-[11px]">{{ $st }}</span>
                        <span class="font-bold text-[#4A342A]">{{ $val }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Shipments Table -->
        <div class="ct-card bg-white p-6 border border-[#D7C9B8] lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-bold text-[#4A342A] uppercase tracking-wide">Recent Shipments</h2>
                    <p class="text-xs text-[#7D5A44]">Live status and ETA calculations</p>
                </div>
                <a href="{{ route('shipments.index') }}" class="text-xs font-semibold text-[#B2967D] hover:text-[#9B7F66] transition-colors">
                    View All &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-[#D7C9B8] text-[#7D5A44] uppercase tracking-wider text-[10px]">
                            <th class="py-2.5 font-bold">Shipment #</th>
                            <th class="py-2.5 font-bold">Route</th>
                            <th class="py-2.5 font-bold">Carrier</th>
                            <th class="py-2.5 font-bold">Status</th>
                            <th class="py-2.5 font-bold">ETA / Delay</th>
                            <th class="py-2.5 font-bold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#D7C9B8]/40">
                        @forelse($recentShipments as $s)
                            <tr class="hover:bg-[#FAF8F5]/80 transition-colors">
                                <td class="py-3 font-mono font-bold text-[#4A342A]">
                                    {{ $s->shipment_number }}
                                </td>
                                <td class="py-3 text-[#7D5A44]">
                                    <span class="font-semibold text-[#4A342A]">{{ $s->origin->city }}</span> &rarr; <span class="font-semibold text-[#4A342A]">{{ $s->destination->city }}</span>
                                </td>
                                <td class="py-3 text-[#7D5A44]">
                                    {{ $s->carrier->name }}
                                </td>
                                <td class="py-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold
                                        @if($s->status === 'DELIVERED') bg-emerald-100 text-emerald-800
                                        @elseif($s->status === 'IN_TRANSIT') bg-blue-100 text-blue-800
                                        @elseif($s->status === 'PICKED_UP') bg-amber-100 text-amber-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ $s->status }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    @if($s->is_delayed)
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800">
                                            +{{ $s->delay_hours }}h Delay
                                        </span>
                                    @else
                                        <span class="text-emerald-700 font-semibold text-[11px]">On Time</span>
                                    @endif
                                </td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('shipments.show', $s->id) }}"
                                        class="px-2.5 py-1 rounded-lg bg-[#FAF8F5] border border-[#D7C9B8] hover:border-[#B2967D] hover:bg-white text-[11px] font-semibold text-[#4A342A] transition-all">
                                        Track
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-[#7D5A44]">No shipments found.</td>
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
                        '#D7C9B8', // CREATED
                        '#B2967D', // BOOKED
                        '#C4AE99', // PICKED_UP
                        '#7D5A44', // IN_TRANSIT
                        '#4A342A'  // DELIVERED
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
                            boxWidth: 12,
                            font: { size: 10, family: "'Plus Jakarta Sans', sans-serif" },
                            color: '#4A342A'
                        }
                    }
                },
                cutout: '68%'
            }
        });
    });
</script>
@endpush
