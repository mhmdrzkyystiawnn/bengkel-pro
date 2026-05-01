@extends('layouts.app')

@section('title', 'Booking Servis')

@section('content')

<div class="max-w-2xl mx-auto">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-gray-800">Form Booking Servis</h1>
        <p class="text-gray-500 text-sm mt-0.5">Isi detail di bawah untuk menjadwalkan servis motor Anda</p>
    </div>

    {{-- Success Alert --}}
    @if(session('success'))
        <div class="flex items-center gap-3 bg-green-50 border border-green-100 text-green-700 px-4 py-3 rounded-xl mb-5 text-sm">
            <i class="fas fa-check-circle text-green-500 flex-shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        {{-- Card top bar --}}
        <div class="h-1.5 w-full" style="background: linear-gradient(90deg, #1d4ed8, #3b82f6);"></div>

        <div class="p-6 md:p-8">
            <form action="{{ route('booking.store') }}" method="POST">
                @csrf

                <div class="space-y-5">

                    {{-- Pilih Layanan --}}
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-2">
                            Pilih Layanan <span class="text-red-400">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-blue-300 text-sm pointer-events-none">
                                <i class="fas fa-tools"></i>
                            </span>
                            <select name="service_id" required
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-700 text-sm focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition appearance-none">
                                <option value="">-- Pilih Layanan --</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                        {{ $service->nama_layanan }} — Rp {{ number_format($service->harga, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-300 pointer-events-none text-xs">
                                <i class="fas fa-chevron-down"></i>
                            </span>
                        </div>
                        @error('service_id')
                            <p class="text-red-500 text-xs mt-1.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Merk Motor & Nomor Plat --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-2">
                                Merk & Tipe Motor <span class="text-red-400">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-blue-300 text-sm pointer-events-none">
                                    <i class="fas fa-motorcycle"></i>
                                </span>
                                <input type="text" name="merk_motor" id="merk_motor" value="{{ old('merk_motor') }}" required
                                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-700 text-sm focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition"
                                    placeholder="Honda Vario 150">
                            </div>
                            @error('merk_motor')
                                <p class="text-red-500 text-xs mt-1.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-2">
                                Nomor Plat <span class="text-red-400">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-blue-300 text-sm pointer-events-none">
                                    <i class="fas fa-id-card"></i>
                                </span>
                                <input type="text" name="nomor_plat" id="nomor_plat" value="{{ old('nomor_plat') }}" required
                                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-700 text-sm focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition font-mono"
                                    placeholder="B 1234 ABC">
                            </div>
                            @error('nomor_plat')
                                <p class="text-red-500 text-xs mt-1.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Tanggal Servis --}}
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-2">
                            Tanggal Servis <span class="text-red-400">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-blue-300 text-sm pointer-events-none">
                                <i class="fas fa-calendar-alt"></i>
                            </span>
                            <input type="date" name="tgl_servis" value="{{ old('tgl_servis') }}" min="{{ date('Y-m-d') }}" required
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-700 text-sm focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition">
                        </div>
                        @error('tgl_servis')
                            <p class="text-red-500 text-xs mt-1.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Keluhan --}}
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-2">
                            Keluhan / Keterangan <span class="text-red-400">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-3.5 text-blue-300 text-sm pointer-events-none">
                                <i class="fas fa-comment-alt"></i>
                            </span>
                            <textarea name="keluhan" rows="4" required
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-700 text-sm focus:outline-none focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-100 transition resize-none"
                                placeholder="Ceritakan masalah motor Anda secara detail...">{{ old('keluhan') }}</textarea>
                        </div>
                        @error('keluhan')
                            <p class="text-red-500 text-xs mt-1.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Submit --}}
                    <div class="pt-2 flex flex-col sm:flex-row gap-3">
                        <button type="submit"
                            class="flex-1 inline-flex items-center justify-center gap-2 py-3.5 rounded-xl text-sm font-bold text-white transition"
                            style="background: linear-gradient(135deg, #1d4ed8, #3b82f6); box-shadow: 0 4px 20px rgba(29,78,216,0.3);">
                            <i class="fas fa-calendar-check text-sm"></i>
                            Kirim Booking
                        </button>
                        <a href="{{ route('booking.index') }}"
                           class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl text-sm font-semibold text-gray-500 bg-gray-100 hover:bg-gray-200 transition">
                            <i class="fas fa-arrow-left text-xs"></i>
                            Kembali
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function fillMotorData() {
    const select = document.getElementById('motorSelect');
    const selected = select.options[select.selectedIndex];
    if (selected.value) {
        document.getElementById('merk_motor').value = selected.dataset.merk || '';
        document.getElementById('nomor_plat').value = selected.dataset.plat || '';
    }
}
</script>
@endpush

@endsection