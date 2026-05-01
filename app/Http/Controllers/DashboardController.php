<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\MotorProfile;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = Auth::user();
        
        // Cek apakah admin
        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }
        
        return $this->customerDashboard();
    }
    
    private function customerDashboard(): View
    {
        $user = Auth::user();
        
        // Booking terbaru user
        $recentBookings = Booking::with('service')
            ->where('user_id', $user->id)
            ->orderBy('tgl_servis', 'desc')
            ->limit(5)
            ->get();
        
        // Motor user
        $motors = MotorProfile::where('user_id', $user->id)->get();
        
        // Stats
        $stats = [
            'total_booking' => Booking::where('user_id', $user->id)->count(),
            'booking_selesai' => Booking::where('user_id', $user->id)->where('status', 'selesai')->count(),
            'booking_pending' => Booking::where('user_id', $user->id)->where('status', 'pending')->count(),
            'total_motor' => $motors->count(),
        ];
        
        return view('dashboard.customer', compact('recentBookings', 'motors', 'stats'));
    }
    
    private function adminDashboard(): View
    {
        // Stats untuk admin
        $stats = [
            'booking_hari_ini' => \App\Models\Booking::whereDate('tgl_servis', now()->toDateString())->count(),
            'booking_pending' => \App\Models\Booking::where('status', 'pending')->count(),
            'booking_proses' => \App\Models\Booking::where('status', 'proses')->count(),
            'total_booking_bulan_ini' => \App\Models\Booking::whereMonth('tgl_servis', now()->month)
                ->whereYear('tgl_servis', now()->year)->count(),
            'total_customer' => \App\Models\User::where('role', 'customer')->count(),
            'total_layanan' => \App\Models\Service::count(),
        ];
        
        // Booking terbaru
        $recentBookings = \App\Models\Booking::with(['user', 'service'])
            ->orderBy('tgl_servis', 'desc')
            ->limit(10)
            ->get();
        
        // Pendapatan bulan ini
        $pendapatanBulanIni = \App\Models\Booking::whereMonth('tgl_servis', now()->month)
            ->whereYear('tgl_servis', now()->year)
            ->where('status', 'selesai')
            ->get()
            ->sum(function ($booking) {
                return $booking->service?->harga ?? 0;
            });
        
        return view('dashboard.admin', compact('stats', 'recentBookings', 'pendapatanBulanIni'));
    }
}