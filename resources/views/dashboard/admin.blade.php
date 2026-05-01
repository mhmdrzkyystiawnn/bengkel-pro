@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

{{-- Welcome Banner --}}
<div class="relative rounded-2xl overflow-hidden mb-6 p-6 md:p-8"
     style="background: linear-gradient(135deg, #1e3a5f 0%, #1d4ed8 100%);">
    <div class="absolute -right-10 -top-10 w-48 h-48 rounded-full bg-white opacity-5"></div>
    <div class="absolute right-20 -bottom-8 w-32 h-32 rounded-full bg-blue-400 opacity-10"></div>
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <p class="text-blue-200 text-sm font-medium mb-1">Selamat datang kembali,</p>
            <h1 class="text-2xl md:text-3xl font-extrabold text-white">Dashboard Admin Bengkel</h1>
            <p class="text-blue-200 text-sm mt-1">{{ now()->isoFormat('dddd, D MMMM Y') }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.bookings.index') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-semibold text-sm text-white transition"
               style="background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25);">
                <i class="fas fa-calendar-alt text-xs"></i> Kelola Booking
            </a>
            <a href="{{ route('katalog.index') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-semibold text-sm text-blue-800 bg-white hover:bg-blue-50 transition">
                <i class="fas fa-eye text-xs"></i> Lihat Katalog
            </a>
        </div>
    </div>
</div>

{{-- Stats Cards --}}
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition">
        <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center mb-3">
            <i class="fas fa-calendar-day text-blue-600 text-sm"></i>
        </div>
        <p class="text-2xl font-extrabold text-gray-800">{{ $stats['booking_hari_ini'] }}</p>
        <p class="text-xs text-gray-400 mt-0.5 font-medium uppercase tracking-wide">Booking Hari Ini</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition">
        <div class="w-9 h-9 rounded-xl bg-yellow-50 flex items-center justify-center mb-3">
            <i class="fas fa-clock text-yellow-500 text-sm"></i>
        </div>
        <p class="text-2xl font-extrabold text-gray-800">{{ $stats['booking_pending'] }}</p>
        <p class="text-xs text-gray-400 mt-0.5 font-medium uppercase tracking-wide">Pending</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition">
        <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center mb-3">
            <i class="fas fa-wrench text-blue-500 text-sm"></i>
        </div>
        <p class="text-2xl font-extrabold text-gray-800">{{ $stats['booking_proses'] }}</p>
        <p class="text-xs text-gray-400 mt-0.5 font-medium uppercase tracking-wide">Dikerjakan</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition">
        <div class="w-9 h-9 rounded-xl bg-green-50 flex items-center justify-center mb-3">
            <i class="fas fa-check-circle text-green-500 text-sm"></i>
        </div>
        <p class="text-2xl font-extrabold text-gray-800">{{ $stats['total_booking_bulan_ini'] }}</p>
        <p class="text-xs text-gray-400 mt-0.5 font-medium uppercase tracking-wide">Booking Bulan Ini</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition">
        <div class="w-9 h-9 rounded-xl bg-purple-50 flex items-center justify-center mb-3">
            <i class="fas fa-users text-purple-500 text-sm"></i>
        </div>
        <p class="text-2xl font-extrabold text-gray-800">{{ $stats['total_customer'] }}</p>
        <p class="text-xs text-gray-400 mt-0.5 font-medium uppercase tracking-wide">Customer</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition">
        <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center mb-3">
            <i class="fas fa-money-bill-wave text-emerald-500 text-sm"></i>
        </div>
        <p class="text-lg font-extrabold text-gray-800 leading-tight">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-0.5 font-medium uppercase tracking-wide">Pendapatan</p>
    </div>
</div>

{{-- Quick Actions --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <a href="{{ route('admin.bookings.index') }}"
       class="group flex items-center gap-3 p-4 bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
        <div class="w-10 h-10 rounded-xl bg-yellow-50 group-hover:bg-yellow-100 flex items-center justify-center transition">
            <i class="fas fa-list-alt text-yellow-600"></i>
        </div>
        <span class="font-semibold text-gray-700 text-sm">Kelola Antrean</span>
    </a>

    <a href="{{ route('admin.services.index') }}"
       class="group flex items-center gap-3 p-4 bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
        <div class="w-10 h-10 rounded-xl bg-blue-50 group-hover:bg-blue-100 flex items-center justify-center transition">
            <i class="fas fa-tools text-blue-600"></i>
        </div>
        <span class="font-semibold text-gray-700 text-sm">Kelola Layanan</span>
    </a>

    <a href="{{ route('admin.laporan.index') }}"
       class="group flex items-center gap-3 p-4 bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
        <div class="w-10 h-10 rounded-xl bg-green-50 group-hover:bg-green-100 flex items-center justify-center transition">
            <i class="fas fa-chart-bar text-green-600"></i>
        </div>
        <span class="font-semibold text-gray-700 text-sm">Laporan</span>
    </a>

    <a href="{{ route('katalog.index') }}"
       class="group flex items-center gap-3 p-4 bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
        <div class="w-10 h-10 rounded-xl bg-purple-50 group-hover:bg-purple-100 flex items-center justify-center transition">
            <i class="fas fa-globe text-purple-600"></i>
        </div>
        <span class="font-semibold text-gray-700 text-sm">Lihat Katalog</span>
    </a>
</div>

{{-- Recent Bookings --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-xl bg-blue-50 flex items-center justify-center">
                <i class="fas fa-calendar-check text-blue-600 text-sm"></i>
            </div>
            <h3 class="font-bold text-gray-800">Booking Terbaru</h3>
        </div>
        <a href="{{ route('admin.bookings.index') }}"
           class="text-xs font-semibold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1 transition">
            Lihat Semua <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Tanggal</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Pelanggan</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Motor</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Layanan</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($recentBookings as $booking)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-4 whitespace-nowrap">
                        <div class="text-sm font-semibold text-gray-700">
                            {{ \Carbon\Carbon::parse($booking->tgl_servis)->format('d M') }}
                        </div>
                        <div class="text-xs text-gray-400">
                            {{ \Carbon\Carbon::parse($booking->tgl_servis)->format('Y') }}
                        </div>
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-xs font-bold flex-shrink-0">
                                {{ strtoupper(substr($booking->user?->name ?? '?', 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-sm font-medium text-gray-800">{{ $booking->user?->name }}</div>
                                <div class="text-xs text-gray-400">{{ $booking->user?->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-700">{{ $booking->merk_motor }}</div>
                        <div class="text-xs text-gray-400">{{ $booking->nomor_plat }}</div>
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-700">{{ $booking->service?->nama_layanan }}</div>
                        <div class="text-xs text-gray-400">Rp {{ number_format($booking->service?->harga ?? 0, 0, ',', '.') }}</div>
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap">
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
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-12 text-center">
                        <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-calendar-times text-gray-400"></i>
                        </div>
                        <p class="text-gray-400 text-sm font-medium">Belum ada booking</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection