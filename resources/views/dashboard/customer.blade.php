@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- Welcome Banner --}}
<div class="relative rounded-2xl overflow-hidden mb-6 p-6 md:p-8"
     style="background: linear-gradient(135deg, #1e3a5f 0%, #1d4ed8 100%);">
    <div class="absolute -right-10 -top-10 w-48 h-48 rounded-full bg-white opacity-5"></div>
    <div class="absolute right-20 -bottom-8 w-32 h-32 rounded-full bg-blue-400 opacity-10"></div>
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-white bg-opacity-15 border border-white border-opacity-20 flex items-center justify-center text-2xl font-extrabold text-white flex-shrink-0">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <p class="text-blue-200 text-sm font-medium mb-0.5">Selamat datang kembali,</p>
                <h1 class="text-2xl md:text-3xl font-extrabold text-white">{{ Auth::user()->name }}</h1>
                <p class="text-blue-200 text-xs mt-1">{{ now()->isoFormat('dddd, D MMMM Y') }}</p>
            </div>
        </div>
        <a href="{{ route('booking.create') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-semibold text-sm text-blue-800 bg-white hover:bg-blue-50 transition self-start md:self-auto">
            <i class="fas fa-plus text-xs"></i> Booking Sekarang
        </a>
    </div>
</div>

{{-- Stats Cards --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition">
        <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center mb-3">
            <i class="fas fa-calendar-alt text-blue-600 text-sm"></i>
        </div>
        <p class="text-2xl font-extrabold text-gray-800">{{ $stats['total_booking'] }}</p>
        <p class="text-xs text-gray-400 mt-0.5 font-medium uppercase tracking-wide">Total Booking</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition">
        <div class="w-9 h-9 rounded-xl bg-green-50 flex items-center justify-center mb-3">
            <i class="fas fa-check-circle text-green-500 text-sm"></i>
        </div>
        <p class="text-2xl font-extrabold text-gray-800">{{ $stats['booking_selesai'] }}</p>
        <p class="text-xs text-gray-400 mt-0.5 font-medium uppercase tracking-wide">Servis Selesai</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition">
        <div class="w-9 h-9 rounded-xl bg-yellow-50 flex items-center justify-center mb-3">
            <i class="fas fa-clock text-yellow-500 text-sm"></i>
        </div>
        <p class="text-2xl font-extrabold text-gray-800">{{ $stats['booking_pending'] }}</p>
        <p class="text-xs text-gray-400 mt-0.5 font-medium uppercase tracking-wide">Booking Aktif</p>
    </div>
</div>

{{-- Main Content Grid --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    {{-- Riwayat Servis --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-blue-50 flex items-center justify-center">
                    <i class="fas fa-history text-blue-600 text-sm"></i>
                </div>
                <h3 class="font-bold text-gray-800">Riwayat Servis</h3>
            </div>
            <a href="{{ route('booking.index') }}"
               class="text-xs font-semibold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1 transition">
                Lihat Semua <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="p-6">
            @if($recentBookings->isEmpty())
                <div class="text-center py-10">
                    <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-calendar-times text-gray-400 text-xl"></i>
                    </div>
                    <p class="text-gray-500 text-sm font-medium mb-1">Belum ada riwayat servis</p>
                    <p class="text-gray-400 text-xs mb-4">Yuk, jadwalkan servis motor pertama Anda!</p>
                    <a href="{{ route('booking.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-white transition"
                       style="background: linear-gradient(135deg, #1d4ed8, #3b82f6);">
                        <i class="fas fa-plus text-xs"></i> Buat Booking
                    </a>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($recentBookings as $booking)
                    <div class="flex items-center justify-between p-4 rounded-xl border border-gray-100 hover:border-blue-100 hover:bg-blue-50 transition group">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0
                                @if($booking->status === 'pending') bg-yellow-50
                                @elseif($booking->status === 'proses') bg-blue-50
                                @else bg-green-50 @endif">
                                <i class="fas fa-motorcycle text-sm
                                    @if($booking->status === 'pending') text-yellow-500
                                    @elseif($booking->status === 'proses') text-blue-500
                                    @else text-green-500 @endif"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">{{ $booking->service?->nama_layanan }}</p>
                                <p class="text-xs text-gray-500">{{ $booking->merk_motor }} &middot; {{ $booking->nomor_plat }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    <i class="fas fa-calendar text-gray-300 mr-1"></i>
                                    {{ \Carbon\Carbon::parse($booking->tgl_servis)->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                        @if($booking->status === 'pending')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-yellow-50 text-yellow-700 border border-yellow-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                                Pending
                            </span>
                        @elseif($booking->status === 'proses')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span>
                                Proses
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-green-50 text-green-700 border border-green-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                Selesai
                            </span>
                        @endif
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Aksi Cepat --}}
    <div class="flex flex-col gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-blue-50 flex items-center justify-center">
                    <i class="fas fa-bolt text-blue-600 text-sm"></i>
                </div>
                <h3 class="font-bold text-gray-800">Aksi Cepat</h3>
            </div>
            <div class="p-4 flex flex-col gap-3">
                <a href="{{ route('booking.create') }}"
                   class="group flex items-center gap-3 p-4 rounded-xl border border-gray-100 hover:border-blue-200 hover:bg-blue-50 transition">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 group-hover:bg-blue-100 flex items-center justify-center transition">
                        <i class="fas fa-calendar-plus text-blue-600"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-700 text-sm">Booking Servis</p>
                        <p class="text-xs text-gray-400">Jadwalkan servis baru</p>
                    </div>
                    <i class="fas fa-chevron-right text-gray-300 text-xs ml-auto"></i>
                </a>

                <a href="{{ route('katalog.index') }}"
                   class="group flex items-center gap-3 p-4 rounded-xl border border-gray-100 hover:border-green-200 hover:bg-green-50 transition">
                    <div class="w-10 h-10 rounded-xl bg-green-50 group-hover:bg-green-100 flex items-center justify-center transition">
                        <i class="fas fa-tools text-green-600"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-700 text-sm">Lihat Layanan</p>
                        <p class="text-xs text-gray-400">Katalog servis & harga</p>
                    </div>
                    <i class="fas fa-chevron-right text-gray-300 text-xs ml-auto"></i>
                </a>

                <a href="{{ route('booking.index') }}"
                   class="group flex items-center gap-3 p-4 rounded-xl border border-gray-100 hover:border-purple-200 hover:bg-purple-50 transition">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 group-hover:bg-purple-100 flex items-center justify-center transition">
                        <i class="fas fa-clipboard-list text-purple-600"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-700 text-sm">Semua Booking</p>
                        <p class="text-xs text-gray-400">Riwayat lengkap servis</p>
                    </div>
                    <i class="fas fa-chevron-right text-gray-300 text-xs ml-auto"></i>
                </a>
            </div>
        </div>

        {{-- Info Card --}}
        <div class="rounded-2xl p-5 relative overflow-hidden"
             style="background: linear-gradient(135deg, #1e3a5f, #1d4ed8);">
            <div class="absolute -right-4 -bottom-4 w-24 h-24 rounded-full bg-white opacity-5"></div>
            <div class="relative z-10">
                <div class="w-9 h-9 rounded-xl bg-white bg-opacity-15 flex items-center justify-center mb-3">
                    <i class="fas fa-headset text-white text-sm"></i>
                </div>
                <p class="font-bold text-white text-sm mb-1">Butuh Bantuan?</p>
                <p class="text-blue-200 text-xs leading-relaxed mb-3">Hubungi kami via WhatsApp untuk informasi lebih lanjut.</p>
                <a href="https://wa.me/6281234567890"
                   class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold text-white bg-white bg-opacity-15 hover:bg-opacity-25 border border-white border-opacity-20 transition">
                    <i class="fab fa-whatsapp"></i> Chat WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>

@endsection