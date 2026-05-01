@extends('layouts.app')

@section('title', 'Katalog Layanan')

@section('content')

{{-- Header --}}
<div class="relative rounded-2xl overflow-hidden mb-8 p-6 md:p-10"
     style="background: linear-gradient(135deg, #1e3a5f 0%, #1d4ed8 100%);">
    <div class="absolute -right-10 -top-10 w-48 h-48 rounded-full bg-white opacity-5"></div>
    <div class="absolute right-24 -bottom-8 w-32 h-32 rounded-full bg-blue-400 opacity-10"></div>
    <div class="relative z-10">
        <span class="inline-flex items-center gap-2 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-full px-3 py-1 text-xs text-blue-100 font-medium mb-4">
            <i class="fas fa-tools text-xs"></i> Katalog Layanan
        </span>
        <h1 class="text-3xl md:text-4xl font-extrabold text-white mb-2">Layanan Servis Terbaik</h1>
        <p class="text-blue-200 text-sm md:text-base max-w-lg">Pilih layanan servis yang tepat untuk motor kesayangan Anda. Dikerjakan oleh teknisi bersertifikat dengan garansi resmi.</p>
    </div>
</div>

{{-- Service Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-10">
    @foreach ($services as $index => $item)
    <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-250 overflow-hidden flex flex-col">

        {{-- Card Top Accent --}}
        <div class="h-1.5 w-full" style="background: linear-gradient(90deg, #1d4ed8, #3b82f6);"></div>

        <div class="p-6 flex flex-col flex-grow">
            {{-- Icon & Badge --}}
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 group-hover:bg-blue-100 flex items-center justify-center transition">
                    @if($index % 3 === 0)
                        <i class="fas fa-wrench text-blue-600 text-lg"></i>
                    @elseif($index % 3 === 1)
                        <i class="fas fa-oil-can text-blue-600 text-lg"></i>
                    @else
                        <i class="fas fa-cogs text-blue-600 text-lg"></i>
                    @endif
                </div>
                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-blue-50 text-blue-600 border border-blue-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                    Tersedia
                </span>
            </div>

            {{-- Name & Description --}}
            <h3 class="text-base font-bold text-gray-800 mb-2">{{ $item->nama_layanan }}</h3>
            <p class="text-gray-500 text-sm leading-relaxed flex-grow">{{ $item->deskripsi }}</p>

            {{-- Divider --}}
            <div class="border-t border-gray-100 my-4"></div>

            {{-- Price & CTA --}}
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-400 font-medium uppercase tracking-wide mb-0.5">Harga Servis</p>
                    <p class="text-xl font-extrabold text-gray-800">
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                    </p>
                </div>
                <a href="{{ route('booking.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-white transition"
                   style="background: linear-gradient(135deg, #1d4ed8, #3b82f6); box-shadow: 0 2px 12px rgba(29,78,216,0.25);">
                    Pesan
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Why Choose Us --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-2">
        <div class="w-8 h-8 rounded-xl bg-blue-50 flex items-center justify-center">
            <i class="fas fa-star text-blue-600 text-sm"></i>
        </div>
        <h3 class="font-bold text-gray-800">Mengapa Memilih Kami?</h3>
    </div>

    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="flex items-start gap-4 p-4 rounded-xl border border-gray-100 hover:border-blue-100 hover:bg-blue-50 transition group">
            <div class="w-10 h-10 rounded-xl bg-green-50 group-hover:bg-green-100 flex items-center justify-center flex-shrink-0 transition">
                <i class="fas fa-box text-green-600 text-sm"></i>
            </div>
            <div>
                <p class="font-semibold text-gray-800 text-sm mb-0.5">Sparepart Original</p>
                <p class="text-xs text-gray-500 leading-relaxed">Gunakan suku cadang asli bersertifikat untuk kualitas dan keamanan terbaik.</p>
            </div>
        </div>

        <div class="flex items-start gap-4 p-4 rounded-xl border border-gray-100 hover:border-blue-100 hover:bg-blue-50 transition group">
            <div class="w-10 h-10 rounded-xl bg-blue-50 group-hover:bg-blue-100 flex items-center justify-center flex-shrink-0 transition">
                <i class="fas fa-shield-alt text-blue-600 text-sm"></i>
            </div>
            <div>
                <p class="font-semibold text-gray-800 text-sm mb-0.5">Garansi 30 Hari</p>
                <p class="text-xs text-gray-500 leading-relaxed">Setiap pekerjaan servis dilengkapi garansi perbaikan selama 30 hari penuh.</p>
            </div>
        </div>

        <div class="flex items-start gap-4 p-4 rounded-xl border border-gray-100 hover:border-blue-100 hover:bg-blue-50 transition group">
            <div class="w-10 h-10 rounded-xl bg-purple-50 group-hover:bg-purple-100 flex items-center justify-center flex-shrink-0 transition">
                <i class="fas fa-user-check text-purple-600 text-sm"></i>
            </div>
            <div>
                <p class="font-semibold text-gray-800 text-sm mb-0.5">Teknisi Bersertifikat</p>
                <p class="text-xs text-gray-500 leading-relaxed">Tim profesional berpengalaman 5+ tahun dan tersertifikasi resmi pabrikan.</p>
            </div>
        </div>

        <div class="flex items-start gap-4 p-4 rounded-xl border border-gray-100 hover:border-blue-100 hover:bg-blue-50 transition group">
            <div class="w-10 h-10 rounded-xl bg-orange-50 group-hover:bg-orange-100 flex items-center justify-center flex-shrink-0 transition">
                <i class="fas fa-receipt text-orange-500 text-sm"></i>
            </div>
            <div>
                <p class="font-semibold text-gray-800 text-sm mb-0.5">Harga Transparan</p>
                <p class="text-xs text-gray-500 leading-relaxed">Tidak ada biaya tersembunyi. Harga yang tertera adalah harga yang Anda bayar.</p>
            </div>
        </div>
    </div>

    {{-- CTA Bottom --}}
    <div class="px-6 pb-6">
        <div class="rounded-xl p-5 flex flex-col md:flex-row items-center justify-between gap-4"
             style="background: linear-gradient(135deg, #1e3a5f, #1d4ed8);">
            <div>
                <p class="font-bold text-white text-sm mb-0.5">Siap untuk booking servis?</p>
                <p class="text-blue-200 text-xs">Jadwalkan sekarang dan motor Anda akan segera ditangani.</p>
            </div>
            <a href="{{ route('booking.create') }}"
               class="flex-shrink-0 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-white bg-opacity-15 hover:bg-opacity-25 border border-white border-opacity-20 transition">
                <i class="fas fa-calendar-plus text-xs"></i>
                Booking Sekarang
            </a>
        </div>
    </div>
</div>

@endsection