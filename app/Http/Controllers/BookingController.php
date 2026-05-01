<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\MotorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        // Tampilkan riwayat booking user yang login
        $bookings = Booking::with('service')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('booking.index', compact('bookings'));
    }

    public function create()
    {
        // Ambil data layanan untuk dipilih di form
        $services = Service::all();
        
        // Ambil motor profil user (untuk auto-fill)
        $motors = MotorProfile::where('user_id', Auth::id())->get();
        
        return view('booking.create', compact('services', 'motors'));
    }

    public function store(Request $request)
    {
        // 1. Validasi input - tidak bisa booking tanggal lampau
        $request->validate([
            'service_id'  => 'required|exists:services,id',
            'merk_motor'  => 'required',
            'nomor_plat'  => 'required',
            'tgl_servis'  => 'required|date|after_or_equal:today',
            'keluhan'     => 'required',
        ]);

        // 2. Simpan ke database
        Booking::create([
            'user_id'     => Auth::id(),
            'service_id'  => $request->service_id,
            'merk_motor'  => $request->merk_motor,
            'nomor_plat'  => strtoupper($request->nomor_plat),
            'tgl_servis'  => $request->tgl_servis,
            'keluhan'     => $request->keluhan,
            'status'      => 'pending',
        ]);

        // 3. Redirect dengan pesan sukses
        return redirect()->route('booking.index')->with('success', 'Booking berhasil dibuat! Silakan datang sesuai jadwal.');
    }
}
