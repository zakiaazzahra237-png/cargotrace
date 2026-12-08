@extends('layouts.app')

@section('title', 'Performance & SLA Reports')
@section('page_title', 'Performance & SLA Analytics')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-espresso">Consignment Performance & Trade Corridor KPIs</h2>
            <p class="text-xs text-cocoa">Historical delivery metrics, on-time percentage, exception breakdown, and carrier SLA compliance.</p>
        </div>
        <button onclick="window.print()"
            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-khaki text-cocoa-dark text-xs font-semibold shadow-xs hover:bg-linen-light transition-all">
            <svg class="w-4 h-4 text-cocoa" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
            </svg>
            <span>Export / Print Report</span>
        </button>
    </div>

    <!-- Summary Metrics Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-khaki shadow-xs">
            <span class="text-[10px] font-bold text-camel-dark uppercase tracking-wider block">Total Audited Shipments</span>
            <span class="text-2xl font-extrabold text-espresso leading-none mt-2 block">{{ $totalConsignments }}</span>
            <span class="text-xs text-cocoa mt-1 block">Live sample size</span>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-khaki shadow-xs">
            <span class="text-[10px] font-bold text-camel-dark uppercase tracking-wider block">On-Time Performance (OTP)</span>
            <span class="text-2xl font-extrabold text-emerald-600 leading-none mt-2 block">{{ $onTimeRate }}%</span>
            <span class="text-xs text-cocoa mt-1 block">Within scenario tolerance</span>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-khaki shadow-xs">
            <span class="text-[10px] font-bold text-camel-dark uppercase tracking-wider block">Delayed Shipments</span>
            <span class="text-2xl font-extrabold text-amber-600 leading-none mt-2 block">{{ $delayedCount }}</span>
            <span class="text-xs text-cocoa mt-1 block">Exceeded corridor threshold</span>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-khaki shadow-xs">
            <span class="text-[10px] font-bold text-camel-dark uppercase tracking-wider block">Successfully Delivered</span>
            <span class="text-2xl font-extrabold text-cocoa leading-none mt-2 block">{{ $deliveredCount }}</span>
            <span class="text-xs text-cocoa mt-1 block">Final destination confirmed</span>
        </div>
    </div>

    <!-- Analytics Breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Carrier SLA Compliance -->
        <div class="bg-white p-6 rounded-2xl border border-khaki shadow-xs space-y-4">
            <h3 class="text-sm font-bold text-espresso uppercase tracking-wide">Carrier Line Compliance</h3>
            <div class="divide-y divide-khaki-light">
                @foreach($carriers as $car)
                    @php
                        $otp = $car->shipments_count > 0 ? round((($car->shipments_count - $car->delayed_count) / $car->shipments_count) * 100, 1) : 100;
                    @endphp
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div>
                            <div class="font-bold text-espresso">{{ $car->name }}</div>
                            <span class="text-camel-dark text-[11px]">{{ $car->shipments_count }} voyages &bull; {{ $car->mode }}</span>
                        </div>
                        <div class="text-right">
                            <span class="font-mono font-bold text-xs {{ $otp >= 85 ? 'text-emerald-600' : 'text-amber-600' }}">{{ $otp }}% OTP</span>
                            <span class="block text-[10px] text-camel-dark">{{ $car->delayed_count }} delays logged</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Exception Frequency -->
        <div class="bg-white p-6 rounded-2xl border border-khaki shadow-xs space-y-4">
            <h3 class="text-sm font-bold text-espresso uppercase tracking-wide">Disruption & Exception Distribution</h3>
            <div class="space-y-3">
                @forelse($exceptionsByType as $type => $count)
                    <div class="text-xs space-y-1">
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-cocoa-dark">{{ $type }}</span>
                            <span class="font-mono font-bold text-espresso">{{ $count }} incidents</span>
                        </div>
                        <div class="w-full bg-linen-dark h-2 rounded-full overflow-hidden">
                            <div class="bg-rose-500 h-2 rounded-full" style="width: {{ min(100, $count * 25) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-camel-dark">No exception records found.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
