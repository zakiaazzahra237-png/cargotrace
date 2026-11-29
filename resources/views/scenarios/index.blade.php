@extends('layouts.app')

@section('title', 'Shipping Corridors & Trade Lanes')
@section('page_title', 'Shipping Corridors & Trade Lanes')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-lg font-bold text-slate-900">Maritime Shipping Corridors & Trade Route Policies</h2>
        <p class="text-xs text-slate-500">
            Real-time tracking and SLA policies across primary international trade corridors, threshold limits, and risk parameters.
        </p>
    </div>

    <!-- Corridors Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($scenarios as $sc)
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between space-y-6">
                <div>
                    <!-- Header -->
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-3 py-1 rounded-lg text-xs font-mono font-bold uppercase tracking-wider bg-slate-900 text-white">
                            {{ $sc->route_code }}
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Active Corridor
                        </span>
                    </div>

                    <h3 class="text-base font-bold text-slate-900 leading-snug mb-2">{{ $sc->name }}</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">{{ $sc->description }}</p>

                    <!-- Metrics Grid -->
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">SLA Delay Threshold:</span>
                            <span class="font-bold font-mono text-slate-900">{{ $sc->delay_threshold_hours }} hours</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Primary Exception Risk:</span>
                            <span class="font-semibold text-rose-700">{{ $sc->primary_exception }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Key Target Metric (KPI):</span>
                            <span class="font-bold text-blue-600">{{ $sc->target_kpi }}</span>
                        </div>
                    </div>
                </div>

                <!-- Statistics Bar -->
                <div class="pt-4 border-t border-slate-100 space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Total Consignments:</span>
                        <span class="font-bold font-mono text-sm text-slate-900">{{ $sc->shipments_count }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Delayed Consignments:</span>
                        <span class="font-bold font-mono text-sm {{ $sc->delayed_count > 0 ? 'text-amber-600' : 'text-emerald-600' }}">
                            {{ $sc->delayed_count }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Delivered Successfully:</span>
                        <span class="font-bold font-mono text-sm text-emerald-700">{{ $sc->delivered_count }}</span>
                    </div>

                    @php
                        $adherence = $sc->shipments_count > 0 ? round((($sc->shipments_count - $sc->delayed_count) / $sc->shipments_count) * 100, 1) : 100;
                    @endphp
                    <div class="pt-2">
                        <div class="flex items-center justify-between text-[11px] mb-1">
                            <span class="text-slate-500">SLA Adherence Rate</span>
                            <span class="font-bold font-mono text-slate-800">{{ $adherence }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $adherence }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Comparative Table -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wide mb-4">
            Corridor Service Level Agreement (SLA) Matrix
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-slate-500 uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4 font-bold">Route Code</th>
                        <th class="py-3 px-4 font-bold">Corridor Name</th>
                        <th class="py-3 px-4 font-bold">Max SLA</th>
                        <th class="py-3 px-4 font-bold">Vulnerability Focus</th>
                        <th class="py-3 px-4 font-bold">Governance KPI</th>
                        <th class="py-3 px-4 font-bold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr class="hover:bg-slate-50/80">
                        <td class="py-3 px-4 font-mono font-bold text-slate-900">SEA-EUR</td>
                        <td class="py-3 px-4 font-medium text-slate-800">Southeast Asia to Europe Corridor</td>
                        <td class="py-3 px-4 font-mono font-bold">12 Hours</td>
                        <td class="py-3 px-4 text-rose-700 font-semibold">CUSTOMS_HOLD</td>
                        <td class="py-3 px-4 font-medium text-blue-600">On-Time Delivery Rate</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">ACTIVE</span></td>
                    </tr>
                    <tr class="hover:bg-slate-50/80">
                        <td class="py-3 px-4 font-mono font-bold text-slate-900">ASIA-NAM</td>
                        <td class="py-3 px-4 font-medium text-slate-800">Asia to North America Trans-Pacific</td>
                        <td class="py-3 px-4 font-mono font-bold">18 Hours</td>
                        <td class="py-3 px-4 text-amber-700 font-semibold">WEATHER_DELAY</td>
                        <td class="py-3 px-4 font-medium text-blue-600">Average Delay Duration</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">ACTIVE</span></td>
                    </tr>
                    <tr class="hover:bg-slate-50/80">
                        <td class="py-3 px-4 font-mono font-bold text-slate-900">SEA-AUS</td>
                        <td class="py-3 px-4 font-medium text-slate-800">Southeast Asia to Australia Corridor</td>
                        <td class="py-3 px-4 font-mono font-bold">24 Hours</td>
                        <td class="py-3 px-4 text-indigo-700 font-semibold">DOCUMENTATION_ISSUE</td>
                        <td class="py-3 px-4 font-medium text-blue-600">Exception Resolution Time</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">ACTIVE</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
