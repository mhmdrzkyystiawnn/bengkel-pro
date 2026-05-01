@extends('layouts.guest')

@section('title', 'Daftar')

@section('content')

<p class="text-gray-400 text-sm mb-1">Bergabung bersama kami,</p>
<h2 class="text-gray-800 text-xl font-semibold mb-6">Buat akun baru</h2>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <!-- Nama Lengkap -->
    <div class="mb-4">
        <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-2">
            Nama Lengkap
        </label>
        <div class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-blue-300 text-sm">
                <i class="fas fa-user"></i>
            </span>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                class="input-field w-full pl-10 pr-4 py-3 rounded-xl text-sm"
                placeholder="Budi Santoso">
        </div>
        @error('name')
            <p class="text-red-500 text-xs mt-1.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
        @enderror
    </div>

    <!-- Email -->
    <div class="mb-4">
        <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-2">
            Alamat Email
        </label>
        <div class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-blue-300 text-sm">
                <i class="fas fa-envelope"></i>
            </span>
            <input type="email" name="email" value="{{ old('email') }}" required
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
                placeholder="Min. 8 karakter">
        </div>
        @error('password')
            <p class="text-red-500 text-xs mt-1.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
        @enderror
    </div>

    <!-- Konfirmasi Password -->
    <div class="mb-6">
        <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-2">
            Konfirmasi Password
        </label>
        <div class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-blue-300 text-sm">
                <i class="fas fa-shield-alt"></i>
            </span>
            <input type="password" name="password_confirmation" required
                class="input-field w-full pl-10 pr-4 py-3 rounded-xl text-sm"
                placeholder="Ulangi password">
        </div>
        @error('password_confirmation')
            <p class="text-red-500 text-xs mt-1.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
        @enderror
    </div>

    <!-- Submit -->
    <button type="submit"
        class="btn-blue w-full flex items-center justify-center gap-2 text-white font-semibold py-3.5 rounded-xl">
        Buat Akun
        <i class="fas fa-user-plus text-sm"></i>
    </button>
</form>

<!-- Divider -->
<div class="flex items-center gap-3 my-5">
    <div class="flex-1 h-px bg-gray-100"></div>
    <span class="text-xs text-gray-300">atau</span>
    <div class="flex-1 h-px bg-gray-100"></div>
</div>

<!-- Login Link -->
<p class="text-center text-sm text-gray-500">
    Sudah punya akun?
    <a href="{{ route('login') }}" class="text-blue-500 font-semibold hover:text-blue-700 transition">
        Masuk Sekarang
    </a>
</p>

@endsection