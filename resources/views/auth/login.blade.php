@extends('layouts.guest')

@section('title', 'Login')

@section('content')

<x-auth-session-status class="mb-4 text-sm text-blue-600 bg-blue-50 px-3 py-2 rounded-lg" :status="session('status')" />

<p class="text-gray-400 text-sm mb-1">Selamat datang kembali,</p>
<h2 class="text-gray-800 text-xl font-semibold mb-5">Masuk ke akun Anda</h2>

<!-- Status Indicator -->
<div class="flex justify-center mb-5">
    <div class="flex items-center gap-2 text-xs text-gray-400">
        <span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span>
        Sistem Online
    </div>
</div>

<form method="POST" action="{{ route('login') }}">
    @csrf

    <!-- Email -->
    <div class="mb-4">
        <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-2">
            Alamat Email
        </label>
        <div class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-blue-300 text-sm">
                <i class="fas fa-envelope"></i>
            </span>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                class="input-field w-full pl-10 pr-4 py-3 rounded-xl text-sm"
                placeholder="email@example.com">
        </div>
        @error('email')
            <p class="text-red-500 text-xs mt-1.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
        @enderror
    </div>

    <!-- Password -->
    <div class="mb-4">
        <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-2">
            Password
        </label>
        <div class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-blue-300 text-sm">
                <i class="fas fa-lock"></i>
            </span>
            <input type="password" name="password" required
                class="input-field w-full pl-10 pr-4 py-3 rounded-xl text-sm"
                placeholder="••••••••">
        </div>
        @error('password')
            <p class="text-red-500 text-xs mt-1.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
        @enderror
    </div>

    <!-- Remember & Forgot -->
    <div class="flex items-center justify-between mb-6">
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="remember"
                class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
            <span class="text-sm text-gray-500">Ingat saya</span>
        </label>
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="text-sm text-blue-500 hover:text-blue-700 transition">
                Lupa password?
            </a>
        @endif
    </div>

    <!-- Submit -->
    <button type="submit"
        class="btn-blue w-full flex items-center justify-center gap-2 text-white font-semibold py-3.5 rounded-xl">
        Masuk
        <i class="fas fa-arrow-right text-sm"></i>
    </button>
</form>

<!-- Divider -->
<div class="flex items-center gap-3 my-5">
    <div class="flex-1 h-px bg-gray-100"></div>
    <span class="text-xs text-gray-300">atau</span>
    <div class="flex-1 h-px bg-gray-100"></div>
</div>

<!-- Register -->
<p class="text-center text-sm text-gray-500">
    Belum punya akun?
    <a href="{{ route('register') }}" class="text-blue-500 font-semibold hover:text-blue-700 transition">
        Daftar Sekarang
    </a>
</p>

@endsection