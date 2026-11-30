@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
<div class="rounded-3xl border border-white/70 bg-[#FAF8F5] p-6 shadow-2xl shadow-[#241812]/30 sm:p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#4A342A] tracking-tight">Masuk ke CargoTrace</h1>
        <p class="text-sm text-[#7D5A44] mt-1">Akses dasbor dan pantau perjalanan kargo Anda.</p>
    </div>

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold text-[#4A342A] uppercase tracking-wider mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full px-3.5 py-2.5 rounded-xl border border-[#D7C9B8] focus:border-[#B2967D] focus:ring-2 focus:ring-[#B2967D]/20 outline-none text-sm text-[#4A342A] transition-all bg-white @error('email') border-rose-500 @enderror"
                placeholder="nama@perusahaan.com">
            @error('email')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-semibold text-[#4A342A] uppercase tracking-wider">Kata Sandi</label>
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
                <span class="text-xs text-[#7D5A44]">Ingat saya</span>
            </label>
        </div>

        <button type="submit"
            class="w-full py-2.5 px-4 rounded-xl bg-[#B2967D] hover:bg-[#9B7F66] text-white font-semibold text-sm shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-[#B2967D]/40">
            Masuk ke Sistem
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-[#D7C9B8]/50 text-center">
        <p class="text-xs text-[#7D5A44]">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="font-semibold text-[#4A342A] hover:text-[#B2967D] transition-colors underline">Daftar sekarang</a>
        </p>
    </div>
</div>

@endsection
