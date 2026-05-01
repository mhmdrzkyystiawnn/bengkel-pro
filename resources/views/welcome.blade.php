@extends('layouts.app')

@section('title', 'Selamat Datang')

@section('content')

{{-- Hero Section --}}
<div class="relative rounded-3xl overflow-hidden mb-12"
     style="background: linear-gradient(135deg, #1e3a5f 0%, #1d4ed8 60%, #3b82f6 100%); min-height: 380px;">

    {{-- Decorative blobs --}}
    <div class="absolute -top-16 -right-16 w-72 h-72 rounded-full bg-white opacity-5"></div>
    <div class="absolute bottom-0 left-1/3 w-48 h-48 rounded-full bg-blue-400 opacity-10"></div>
    <div class="absolute top-1/2 right-1/4 w-32 h-32 rounded-full bg-white opacity-5"></div>

    <div class="relative px-8 py-16 md:py-24 text-center text-white">
        <div class="inline-flex items-center gap-2 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-full px-4 py-1.5 text-sm text-blue-100 mb-6 backdrop-blur-sm">
            <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
            Menerima booking online setiap hari
        </div>
        <h1 class="text-4xl md:text-6xl font-extrabold mb-4 leading-tight">
            Servis Motor<br>
            Tanpa Antre, Cepat & Terpercaya
        </h1>
        <p class="text-lg md:text-xl mb-10 text-blue-100 max-w-xl mx-auto">
            Rawat motor Anda di bengkel profesional dengan teknisi berpengalaman dan bergaransi.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('booking.create') }}"
               class="inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-full font-bold text-white transition shadow-lg"
               style="background: linear-gradient(135deg, #f97316, #ea580c); box-shadow: 0 4px 20px rgba(249,115,22,0.4);">
                <i class="fas fa-calendar-check"></i>
                Booking Sekarang
            </a>
            <a href="/katalog"
               class="inline-flex items-center justify-center gap-2 bg-white bg-opacity-15 hover:bg-opacity-25 border border-white border-opacity-30 text-white px-8 py-3.5 rounded-full font-bold transition backdrop-blur-sm">
                <i class="fas fa-list"></i>
                Lihat Layanan
            </a>
        </div>
    </div>
</div>

{{-- Stats Bar --}}
<div class="grid grid-cols-3 gap-4 mb-12">
    <div class="bg-white rounded-2xl p-5 text-center shadow-sm border border-gray-100">
        <div class="text-3xl font-extrabold text-blue-600 mb-1">2.500+</div>
        <div class="text-xs text-gray-500 font-medium uppercase tracking-wide">Motor Diservis</div>
    </div>
    <div class="bg-white rounded-2xl p-5 text-center shadow-sm border border-gray-100">
        <div class="text-3xl font-extrabold text-blue-600 mb-1">10+</div>
        <div class="text-xs text-gray-500 font-medium uppercase tracking-wide">Teknisi Ahli</div>
    </div>
    <div class="bg-white rounded-2xl p-5 text-center shadow-sm border border-gray-100">
        <div class="text-3xl font-extrabold text-blue-600 mb-1">4.9★</div>
        <div class="text-xs text-gray-500 font-medium uppercase tracking-wide">Rating Pelanggan</div>
    </div>
</div>

{{-- Fitur Utama --}}
<div class="mb-12">
    <div class="text-center mb-8">
        <span class="text-xs font-semibold uppercase tracking-widest text-blue-500">Mengapa Kami</span>
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mt-1">Kepercayaan Adalah Prioritas</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all duration-200">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-4" style="background: #eff6ff;">
                <i class="fas fa-clock text-xl text-blue-600"></i>
            </div>
            <h3 class="text-base font-bold text-gray-800 mb-2">Cepat & Tepat Waktu</h3>
            <p class="text-gray-500 text-sm leading-relaxed">Servis selesai sesuai estimasi dengan kualitas pekerjaan yang terjamin.</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all duration-200">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-4" style="background: #fff7ed;">
                <i class="fas fa-user-check text-xl text-orange-500"></i>
            </div>
            <h3 class="text-base font-bold text-gray-800 mb-2">Teknisi Bersertifikat</h3>
            <p class="text-gray-500 text-sm leading-relaxed">Tim teknisi kami berpengalaman lebih dari 5 tahun dan tersertifikasi resmi.</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all duration-200">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-4" style="background: #f0fdf4;">
                <i class="fas fa-shield-alt text-xl text-green-500"></i>
            </div>
            <h3 class="text-base font-bold text-gray-800 mb-2">Garansi Servis</h3>
            <p class="text-gray-500 text-sm leading-relaxed">Setiap pekerjaan servis dilengkapi garansi perbaikan selama 30 hari.</p>
        </div>
    </div>
</div>

{{-- Layanan Populer --}}
<div class="mb-12">
    <div class="flex items-center justify-between mb-6">
        <div>
            <span class="text-xs font-semibold uppercase tracking-widest text-blue-500">Layanan</span>
            <h2 class="text-2xl font-bold text-gray-800 mt-0.5">Layanan Populer</h2>
        </div>
        <a href="/katalog" class="text-sm text-blue-600 hover:text-blue-700 font-semibold inline-flex items-center gap-1.5 hover:gap-2.5 transition-all">
            Lihat Semua <i class="fas fa-arrow-right text-xs"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md hover:-translate-y-1 transition-all duration-200 group">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center mb-4">
                <i class="fas fa-wrench text-blue-600"></i>
            </div>
            <h3 class="text-base font-bold text-gray-800 mb-1">Servis Rutin</h3>
            <p class="text-gray-400 text-sm mb-4">Pengecekan standar, pembersihan karburator & busi.</p>
            <div class="flex items-center justify-between">
                <span class="text-xl font-extrabold text-blue-700">Rp 50.000</span>
                <a href="{{ route('booking.create') }}" class="text-xs font-semibold text-blue-500 hover:text-blue-700 transition">
                    Booking <i class="fas fa-arrow-right ml-0.5"></i>
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md hover:-translate-y-1 transition-all duration-200 group">
            <div class="w-10 h-10 rounded-xl bg-orange-50 flex items-center justify-center mb-4">
                <i class="fas fa-oil-can text-orange-500"></i>
            </div>
            <h3 class="text-base font-bold text-gray-800 mb-1">Ganti Oli</h3>
            <p class="text-gray-400 text-sm mb-4">Ganti oli mesin dan gear dengan produk berkualitas.</p>
            <div class="flex items-center justify-between">
                <span class="text-xl font-extrabold text-blue-700">Rp 45.000</span>
                <a href="{{ route('booking.create') }}" class="text-xs font-semibold text-blue-500 hover:text-blue-700 transition">
                    Booking <i class="fas fa-arrow-right ml-0.5"></i>
                </a>
            </div>
        </div>

        <div class="relative bg-white rounded-2xl shadow-sm border border-blue-100 p-6 hover:shadow-md hover:-translate-y-1 transition-all duration-200 overflow-hidden">
            <div class="absolute top-3 right-3">
                <span class="text-xs font-semibold bg-blue-600 text-white px-2 py-0.5 rounded-full">Populer</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center mb-4">
                <i class="fas fa-cogs text-blue-600"></i>
            </div>
            <h3 class="text-base font-bold text-gray-800 mb-1">Servis Besar</h3>
            <p class="text-gray-400 text-sm mb-4">Pembersihan total kerak mesin & tune up menyeluruh.</p>
            <div class="flex items-center justify-between">
                <span class="text-xl font-extrabold text-blue-700">Rp 150.000</span>
                <a href="{{ route('booking.create') }}" class="text-xs font-semibold text-blue-500 hover:text-blue-700 transition">
                    Booking <i class="fas fa-arrow-right ml-0.5"></i>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- CTA Banner --}}
<div class="rounded-3xl p-8 md:p-12 text-center text-white mb-4 relative overflow-hidden"
     style="background: linear-gradient(135deg, #1e3a5f, #1d4ed8);">
    <div class="absolute -right-10 -top-10 w-48 h-48 rounded-full bg-white opacity-5"></div>
    <div class="absolute -left-10 -bottom-10 w-48 h-48 rounded-full bg-blue-400 opacity-10"></div>
    <div class="relative z-10">
        <h2 class="text-2xl md:text-3xl font-extrabold mb-3">Motor Anda Butuh Perawatan?</h2>
        <p class="text-blue-200 mb-6 max-w-md mx-auto text-sm">Jangan tunda servis motor Anda. Booking sekarang dan dapatkan penanganan terbaik dari teknisi kami.</p>
        <a href="{{ route('booking.create') }}"
           class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full font-bold text-white transition"
           style="background: linear-gradient(135deg, #f97316, #ea580c); box-shadow: 0 4px 20px rgba(249,115,22,0.4);">
            <i class="fas fa-calendar-plus"></i>
            Booking Sekarang
        </a>
    </div>
</div>

@endsection