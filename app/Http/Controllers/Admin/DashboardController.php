<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\View\View;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        
        // Stats untuk dashboard
        $stats = [
            'booking_hari_ini' => Booking::whereDate('tgl_servis', $today)->count(),
            'booking_pending' => Booking::where('status', 'pending')->count(),
            'booking_proses' => Booking::where('status', 'proses')->count(),
            'total_booking_bulan_ini' => Booking::whereMonth('tgl_servis', now()->month)
                ->whereYear('tgl_servis', now()->year)->count(),
        ];

        // Booking terbaru
        $recentBookings = Booking::with(['user', 'service'])
            ->orderBy('tgl_servis', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }
}