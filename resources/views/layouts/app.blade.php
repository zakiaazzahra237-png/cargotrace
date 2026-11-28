<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F5F1EA]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - CargoTrace Global Tracking</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Leaflet CSS for Interactive Maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full bg-[#F5F1EA] text-[#4A342A] flex antialiased selection:bg-[#B2967D] selection:text-white">

    <!-- SIDEBAR (Khaki / Warm Surface) -->
    <aside class="w-64 bg-[#E9E1D7] border-r border-[#D7C9B8] flex flex-col justify-between flex-shrink-0 min-h-screen">
        <div>
            <!-- Brand Logo -->
            <div class="h-18 px-6 border-b border-[#D7C9B8] flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-[#4A342A] flex items-center justify-center text-[#F5F1EA] shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="text-lg font-bold tracking-tight text-[#4A342A]">Cargo<span class="text-[#B2967D]">Trace</span></span>
                        <span class="block text-[9px] uppercase tracking-widest text-[#7D5A44] font-semibold">Visibility SaaS</span>
                    </div>
                </a>
            </div>

            <!-- Role Badge Pill -->
            <div class="px-6 py-3.5 bg-[#FAF8F5]/60 border-b border-[#D7C9B8]/60 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full @if(auth()->user()->isAdmin()) bg-amber-500 @elseif(auth()->user()->isOperator()) bg-blue-500 @else bg-emerald-500 @endif animate-pulse"></span>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#7D5A44]">
                        {{ auth()->user()->role }} Workspace
                    </span>
                </div>
                <span class="text-[10px] text-[#7D5A44]/70 font-mono">v1.0</span>
            </div>

            <!-- Navigation Links -->
            <nav class="p-4 space-y-1 text-sm">
                <div class="px-3 py-1.5 text-[10px] font-bold text-[#7D5A44] uppercase tracking-wider">Overview</div>
                
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-[#4A342A] text-white shadow-sm' : 'text-[#4A342A] hover:bg-[#D7C9B8]/60' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('dashboard') ? 'text-[#B2967D]' : 'text-[#7D5A44]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('shipments.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('shipments.*') ? 'bg-[#4A342A] text-white shadow-sm' : 'text-[#4A342A] hover:bg-[#D7C9B8]/60' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('shipments.*') ? 'text-[#B2967D]' : 'text-[#7D5A44]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <span>Shipments</span>
                </a>

                <a href="{{ route('tracking.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('tracking.*') ? 'bg-[#4A342A] text-white shadow-sm' : 'text-[#4A342A] hover:bg-[#D7C9B8]/60' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('tracking.*') ? 'text-[#B2967D]' : 'text-[#7D5A44]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                    </svg>
                    <span>Live Tracking & Map</span>
                </a>

                <!-- Operations Section (Admin & Operator) -->
                @if(auth()->user()->isAdmin() || auth()->user()->isOperator())
                    <div class="pt-4 px-3 py-1.5 text-[10px] font-bold text-[#7D5A44] uppercase tracking-wider">Logistics Ops</div>

                    <a href="{{ route('exceptions.index') }}"
                        class="flex items-center justify-between px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('exceptions.*') ? 'bg-[#4A342A] text-white shadow-sm' : 'text-[#4A342A] hover:bg-[#D7C9B8]/60' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('exceptions.*') ? 'text-[#B2967D]' : 'text-[#7D5A44]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            <span>Exceptions</span>
                        </div>
                        @php $openExceptions = \App\Models\ShipmentException::where('status', '!=', 'RESOLVED')->count(); @endphp
                        @if($openExceptions > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white">{{ $openExceptions }}</span>
                        @endif
                    </a>

                    <a href="{{ route('carriers.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('carriers.*') ? 'bg-[#4A342A] text-white shadow-sm' : 'text-[#4A342A] hover:bg-[#D7C9B8]/60' }}">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('carriers.*') ? 'text-[#B2967D]' : 'text-[#7D5A44]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                        <span>Carriers</span>
                    </a>

                    <a href="{{ route('locations.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('locations.*') ? 'bg-[#4A342A] text-white shadow-sm' : 'text-[#4A342A] hover:bg-[#D7C9B8]/60' }}">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('locations.*') ? 'text-[#B2967D]' : 'text-[#7D5A44]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>Ports & Locations</span>
                    </a>
                @endif

                <!-- System & Scenarios (Admin Only) -->
                @if(auth()->user()->isAdmin())
                    <div class="pt-4 px-3 py-1.5 text-[10px] font-bold text-[#7D5A44] uppercase tracking-wider">Governance</div>

                    <a href="{{ route('scenarios.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('scenarios.*') ? 'bg-[#4A342A] text-white shadow-sm' : 'text-[#4A342A] hover:bg-[#D7C9B8]/60' }}">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('scenarios.*') ? 'text-[#B2967D]' : 'text-[#7D5A44]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                        </svg>
                        <span>3 Scenarios Engine</span>
                    </a>

                    <a href="{{ route('audit-logs.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('audit-logs.*') ? 'bg-[#4A342A] text-white shadow-sm' : 'text-[#4A342A] hover:bg-[#D7C9B8]/60' }}">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('audit-logs.*') ? 'text-[#B2967D]' : 'text-[#7D5A44]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>Audit Trail</span>
                    </a>
                @endif
            </nav>
        </div>

        <!-- Sidebar Footer / User Profile & Logout -->
        <div class="p-4 border-t border-[#D7C9B8] bg-[#FAF8F5]/80">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-full bg-[#B2967D] text-white flex items-center justify-center font-bold text-sm shadow-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="overflow-hidden flex-1">
                    <p class="text-xs font-bold text-[#4A342A] truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-[#7D5A44] truncate">{{ auth()->user()->email }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full py-2 px-3 rounded-xl border border-[#D7C9B8] hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700 text-[#7D5A44] text-xs font-semibold flex items-center justify-center gap-2 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN WRAPPER -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <!-- TOPBAR -->
        <header class="h-18 bg-white border-b border-[#D7C9B8] px-8 flex items-center justify-between sticky top-0 z-30 shadow-xs">
            <div class="flex items-center gap-4">
                <h1 class="text-xl font-bold text-[#4A342A] tracking-tight">@yield('page_title', 'Shipment Visibility Dashboard')</h1>
                <div class="hidden md:flex items-center gap-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-[#F5F1EA] text-[#7D5A44] border border-[#D7C9B8]">
                        Skenario A, B, C Active
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <!-- Notifications Bell -->
                <a href="{{ route('notifications.index') }}"
                    class="relative p-2 rounded-xl text-[#7D5A44] hover:text-[#4A342A] hover:bg-[#F5F1EA] transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    @php $unreadCount = auth()->user()->notifications()->where('is_read', false)->count(); @endphp
                    @if($unreadCount > 0)
                        <span class="absolute top-1 right-1 w-4 h-4 rounded-full bg-rose-500 text-white text-[9px] font-bold flex items-center justify-center">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </a>

                <!-- User Badge -->
                <div class="hidden sm:flex items-center gap-2 pl-3 border-l border-[#D7C9B8]">
                    <span class="text-xs font-semibold text-[#4A342A]">{{ auth()->user()->name }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase
                        @if(auth()->user()->isAdmin()) bg-amber-100 text-amber-800 border border-amber-300
                        @elseif(auth()->user()->isOperator()) bg-blue-100 text-blue-800 border border-blue-300
                        @else bg-emerald-100 text-emerald-800 border border-emerald-300 @endif">
                        {{ auth()->user()->role }}
                    </span>
                </div>
            </div>
        </header>

        <!-- FLASH NOTIFICATIONS -->
        <div class="px-8 pt-6">
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif
        </div>

        <!-- MAIN BODY CONTENT -->
        <main class="flex-1 p-8">
            @yield('content')
        </main>

        <!-- FOOTER -->
        <footer class="py-4 px-8 border-t border-[#D7C9B8]/60 text-xs text-[#7D5A44] flex items-center justify-between bg-[#F5F1EA]">
            <p>CargoTrace Visibility Platform &bull; Built with Laravel & MySQL &bull; Warm Minimalist Architecture</p>
            <p class="font-mono text-[11px]">System Time: {{ now()->timezone('Asia/Jakarta')->format('d M Y H:i:s') }} WIB</p>
        </footer>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('scripts')
</body>
</html>
