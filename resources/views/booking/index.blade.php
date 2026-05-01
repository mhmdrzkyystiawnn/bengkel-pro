@extends('layouts.app')

@section('title', 'Riwayat Booking')

@section('content')

{{-- Header --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-gray-800">Riwayat Booking</h1>
        <p class="text-gray-500 text-sm mt-0.5">Pantau status servis motor Anda</p>
    </div>
    <a href="{{ route('booking.create') }}"
       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white transition self-start sm:self-auto"
       style="background: linear-gradient(135deg, #1d4ed8, #3b82f6); box-shadow: 0 2px 12px rgba(29,78,216,0.25);">
        <i class="fas fa-plus text-xs"></i> Booking Baru
    </a>
</div>

{{-- Success Alert --}}
@if(session('success'))
    <div class="flex items-center gap-3 bg-green-50 border border-green-100 text-green-700 px-4 py-3 rounded-xl mb-5 text-sm">
        <i class="fas fa-check-circle text-green-500 flex-shrink-0"></i>
        {{ session('success') }}
    </div>
@endif

@if($bookings->isEmpty())
    {{-- Empty State --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center">
        <div class="w-16 h-16 rounded-2xl bg-blue-50 flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-calendar-times text-blue-400 text-2xl"></i>
        </div>
        <h3 class="font-bold text-gray-700 mb-1">Belum ada booking</h3>
        <p class="text-gray-400 text-sm mb-5">Yuk, jadwalkan servis motor pertama Anda!</p>
        <a href="{{ route('booking.create') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white transition"
           style="background: linear-gradient(135deg, #1d4ed8, #3b82f6);">
            <i class="fas fa-plus text-xs"></i> Buat Booking Pertama
        </a>
    </div>

@else
    <div class="space-y-4">
        @foreach($bookings as $booking)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition overflow-hidden">

            {{-- Status accent bar --}}
            <div class="h-1 w-full
                @if($booking->status === 'pending') bg-yellow-400
                @elseif($booking->status === 'proses') bg-blue-500
                @else bg-green-500 @endif">
            </div>

            <div class="p-5 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">

                    {{-- Left: Info --}}
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0
                            @if($booking->status === 'pending') bg-yellow-50
                            @elseif($booking->status === 'proses') bg-blue-50
                            @else bg-green-50 @endif">
                            <i class="fas fa-motorcycle text-base
                                @if($booking->status === 'pending') text-yellow-500
                                @elseif($booking->status === 'proses') text-blue-500
                                @else text-green-500 @endif"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 text-base">{{ $booking->service->nama_layanan }}</h3>
                            <p class="text-sm text-gray-500 mt-0.5">
                                {{ $booking->merk_motor }}
                                <span class="mx-1.5 text-gray-300">&middot;</span>
                                <span class="font-mono text-xs bg-gray-100 px-1.5 py-0.5 rounded">{{ $booking->nomor_plat }}</span>
                            </p>
                        </div>
                    </div>

                    {{-- Right: Status badge --}}
                    @if($booking->status === 'pending')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-full bg-yellow-50 text-yellow-700 border border-yellow-100 self-start">
                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                            Menunggu
                        </span>
                    @elseif($booking->status === 'proses')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-100 self-start">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span>
                            Sedang Dikerjakan
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-full bg-green-50 text-green-700 border border-green-100 self-start">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                            Selesai
                        </span>
                    @endif
                </div>

                {{-- Detail row --}}
                <div class="mt-4 pt-4 border-t border-gray-100 flex flex-wrap gap-x-6 gap-y-2">
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <i class="fas fa-calendar text-gray-300"></i>
                        {{ \Carbon\Carbon::parse($booking->tgl_servis)->format('d M Y') }}
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <i class="fas fa-comment-alt text-gray-300"></i>
                        {{ Str::limit($booking->keluhan, 60) }}
                    </div>
                    @if($booking->service)
                    <div class="flex items-center gap-2 text-xs text-gray-500 ml-auto">
                        <i class="fas fa-tag text-gray-300"></i>
                        <span class="font-semibold text-gray-700">Rp {{ number_format($booking->service->harga, 0, ',', '.') }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif

@endsection