@extends('layouts.app')

@section('title', '3 Scenarios Engine')
@section('page_title', 'Multi-Scenario Visibility Governance')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-lg font-bold text-[#4A342A]">Three Mandatory Shipping Scenarios Architecture</h2>
        <p class="text-xs text-[#7D5A44]">
            Comprehensive policy engine simulating simultaneous trade flows across distinct corridors, delay tolerances, and risk factors.
        </p>
    </div>

    <!-- Scenarios Deep-Dive Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($scenarios as $sc)
            <div class="ct-card bg-white p-6 border border-[#D7C9B8] flex flex-col justify-between space-y-6">
                <div>
                    <!-- Header -->
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider
                            @if($sc->scenario_key === 'SCENARIO_A') bg-amber-100 text-amber-900 border border-amber-300
                            @elseif($sc->scenario_key === 'SCENARIO_B') bg-sky-100 text-sky-900 border border-sky-300
                            @else bg-emerald-100 text-emerald-900 border border-emerald-300 @endif">
                            {{ $sc->scenario_key }} &bull; {{ $sc->route_code }}
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Active Engine
                        </span>
                    </div>

                    <h3 class="text-base font-bold text-[#4A342A] leading-snug mb-2">{{ $sc->name }}</h3>
                    <p class="text-xs text-[#7D5A44] leading-relaxed mb-4">{{ $sc->description }}</p>

                    <!-- Metrics Grid -->
                    <div class="p-4 rounded-xl bg-[#FAF8F5] border border-[#D7C9B8]/60 space-y-2.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-[#7D5A44]">SLA Delay Threshold:</span>
                            <span class="font-bold font-mono text-[#4A342A]">{{ $sc->delay_threshold_hours }} hours</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#7D5A44]">Primary Exception Risk:</span>
                            <span class="font-semibold text-rose-800">{{ $sc->primary_exception }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#7D5A44]">Key Target Metric (KPI):</span>
                            <span class="font-bold text-[#B2967D]">{{ $sc->target_kpi }}</span>
                        </div>
                    </div>
                </div>

                <!-- Statistics Bar -->
                <div class="pt-4 border-t border-[#D7C9B8]/60 space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-[#7D5A44]">Total Consignments:</span>
                        <span class="font-bold font-mono text-sm text-[#4A342A]">{{ $sc->shipments_count }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#7D5A44]">Delayed Consignments:</span>
                        <span class="font-bold font-mono text-sm {{ $sc->delayed_count > 0 ? 'text-amber-700' : 'text-emerald-700' }}">
                            {{ $sc->delayed_count }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#7D5A44]">Delivered Successfully:</span>
                        <span class="font-bold font-mono text-sm text-emerald-800">{{ $sc->delivered_count }}</span>
                    </div>

                    @php
                        $adherence = $sc->shipments_count > 0 ? round((($sc->shipments_count - $sc->delayed_count) / $sc->shipments_count) * 100, 1) : 100;
                    @endphp
                    <div class="pt-2">
                        <div class="flex items-center justify-between text-[11px] mb-1">
                            <span class="text-[#7D5A44]">SLA Adherence Rate</span>
                            <span class="font-bold font-mono text-[#4A342A]">{{ $adherence }}%</span>
                        </div>
                        <div class="w-full bg-[#E9E1D7] h-2 rounded-full overflow-hidden">
                            <div class="bg-[#4A342A] h-2 rounded-full" style="width: {{ $adherence }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Comparative Table -->
    <div class="ct-card bg-white p-6 border border-[#D7C9B8]">
        <h3 class="text-sm font-bold text-[#4A342A] uppercase tracking-wide mb-4">
            Comparative Scenario Parameter Matrix
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#D7C9B8] bg-[#FAF8F5] text-[#7D5A44] uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4 font-bold">Scenario Key</th>
                        <th class="py-3 px-4 font-bold">Corridor Name</th>
                        <th class="py-3 px-4 font-bold">Threshold</th>
                        <th class="py-3 px-4 font-bold">Vulnerability Focus</th>
                        <th class="py-3 px-4 font-bold">Governance KPI</th>
                        <th class="py-3 px-4 font-bold">Simultaneous Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D7C9B8]/40">
                    <tr class="hover:bg-[#FAF8F5]/80">
                        <td class="py-3 px-4 font-mono font-bold text-amber-900">SCENARIO_A</td>
                        <td class="py-3 px-4 font-medium">Southeast Asia to Europe (SEA-EUR)</td>
                        <td class="py-3 px-4 font-mono font-bold">12 Hours</td>
                        <td class="py-3 px-4 text-rose-800 font-semibold">CUSTOMS_HOLD</td>
                        <td class="py-3 px-4 font-medium text-[#B2967D]">On-Time Delivery Rate</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">ACTIVE & PARALLEL</span></td>
                    </tr>
                    <tr class="hover:bg-[#FAF8F5]/80">
                        <td class="py-3 px-4 font-mono font-bold text-sky-900">SCENARIO_B</td>
                        <td class="py-3 px-4 font-medium">Asia to North America (ASIA-NAM)</td>
                        <td class="py-3 px-4 font-mono font-bold">18 Hours</td>
                        <td class="py-3 px-4 text-sky-800 font-semibold">WEATHER_DELAY</td>
                        <td class="py-3 px-4 font-medium text-[#B2967D]">Average Delay Duration</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">ACTIVE & PARALLEL</span></td>
                    </tr>
                    <tr class="hover:bg-[#FAF8F5]/80">
                        <td class="py-3 px-4 font-mono font-bold text-emerald-900">SCENARIO_C</td>
                        <td class="py-3 px-4 font-medium">Southeast Asia to Australia (SEA-AUS)</td>
                        <td class="py-3 px-4 font-mono font-bold">24 Hours</td>
                        <td class="py-3 px-4 text-indigo-800 font-semibold">DOCUMENTATION_ISSUE</td>
                        <td class="py-3 px-4 font-medium text-[#B2967D]">Exception Resolution Time</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">ACTIVE & PARALLEL</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
