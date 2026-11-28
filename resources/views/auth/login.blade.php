@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-[#D7C9B8] p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#4A342A] tracking-tight">Sign In</h1>
        <p class="text-sm text-[#7D5A44] mt-1">Access your shipment dashboard and tracking feeds.</p>
    </div>

    <!-- Quick Demo Credential Pills (Sangat Membantu saat Ujian/Demo UAS) -->
    <div class="mb-6 p-3.5 bg-[#F5F1EA] rounded-xl border border-[#D7C9B8]">
        <span class="block text-xs font-semibold text-[#7D5A44] uppercase tracking-wider mb-2">⚡ Quick Demo Login:</span>
        <div class="grid grid-cols-3 gap-2 text-xs">
            <button type="button" onclick="fillCredentials('admin@cargotrace.com', 'password123')"
                class="py-1.5 px-2 bg-white rounded-lg border border-[#D7C9B8] hover:border-[#B2967D] hover:bg-[#FAF8F5] text-left transition-all">
                <span class="font-bold block text-[#4A342A]">Admin</span>
                <span class="text-[10px] text-[#7D5A44]">Full Control</span>
            </button>
            <button type="button" onclick="fillCredentials('operator@cargotrace.com', 'password123')"
                class="py-1.5 px-2 bg-white rounded-lg border border-[#D7C9B8] hover:border-[#B2967D] hover:bg-[#FAF8F5] text-left transition-all">
                <span class="font-bold block text-[#4A342A]">Operator</span>
                <span class="text-[10px] text-[#7D5A44]">Logistics OPS</span>
            </button>
            <button type="button" onclick="fillCredentials('budi@globalindotech.com', 'password123')"
                class="py-1.5 px-2 bg-white rounded-lg border border-[#D7C9B8] hover:border-[#B2967D] hover:bg-[#FAF8F5] text-left transition-all">
                <span class="font-bold block text-[#4A342A]">Customer</span>
                <span class="text-[10px] text-[#7D5A44]">Cargo Owner</span>
            </button>
        </div>
    </div>

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold text-[#4A342A] uppercase tracking-wider mb-1.5">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full px-3.5 py-2.5 rounded-xl border border-[#D7C9B8] focus:border-[#B2967D] focus:ring-2 focus:ring-[#B2967D]/20 outline-none text-sm text-[#4A342A] transition-all bg-white @error('email') border-rose-500 @enderror"
                placeholder="name@company.com">
            @error('email')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-semibold text-[#4A342A] uppercase tracking-wider">Password</label>
            </div>
            <input id="password" type="password" name="password" required
                class="w-full px-3.5 py-2.5 rounded-xl border border-[#D7C9B8] focus:border-[#B2967D] focus:ring-2 focus:ring-[#B2967D]/20 outline-none text-sm text-[#4A342A] transition-all bg-white @error('password') border-rose-500 @enderror"
                placeholder="••••••••">
            @error('password')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between pt-1">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" class="w-4 h-4 rounded border-[#D7C9B8] text-[#B2967D] focus:ring-[#B2967D]/20">
                <span class="text-xs text-[#7D5A44]">Remember this device</span>
            </label>
        </div>

        <button type="submit"
            class="w-full py-2.5 px-4 rounded-xl bg-[#B2967D] hover:bg-[#9B7F66] text-white font-semibold text-sm shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-[#B2967D]/40">
            Sign In to Dashboard
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-[#D7C9B8]/50 text-center">
        <p class="text-xs text-[#7D5A44]">
            Don't have an enterprise account?
            <a href="{{ route('register') }}" class="font-semibold text-[#4A342A] hover:text-[#B2967D] transition-colors underline">Register here</a>
        </p>
    </div>
</div>

<script>
    function fillCredentials(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endsection
