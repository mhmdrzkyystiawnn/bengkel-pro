<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(): View
    {
        $bulan = request('bulan', now()->month);
        $tahun = request('tahun', now()->year);

        $bookings = Booking::whereMonth('tgl_servis', $bulan)
            ->whereYear('tgl_servis', $tahun)
            ->with(['user', 'service'])
            ->get();

        $totalBooking = $bookings->count();
        $totalPendapatan = $bookings->sum(function ($booking) {
            return $booking->service?->harga ?? 0;
        });

        $statsByStatus = [
            'pending' => $bookings->where('status', 'pending')->count(),
            'proses' => $bookings->where('status', 'proses')->count(),
            'selesai' => $bookings->where('status', 'selesai')->count(),
        ];

        // Data untuk chart (7 hari terakhir)
        $chartData = $this->getChartData();

        return view('admin.laporan.index', compact(
            'bookings', 
            'totalBooking', 
            'totalPendapatan', 
            'statsByStatus',
            'chartData',
            'bulan',
            'tahun'
        ));
    }

    public function export()
    {
        $bulan = request('bulan', now()->month);
        $tahun = request('tahun', now()->year);

        $bookings = Booking::whereMonth('tgl_servis', $bulan)
            ->whereYear('tgl_servis', $tahun)
            ->with(['user', 'service'])
            ->get();

        $filename = 'laporan-servis-'.Carbon::createFromDate($tahun, $bulan, 1)->format('F-Y').'.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function() use ($bookings) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['No', 'Tanggal', 'Pelanggan', 'Motor', 'Plat', 'Layanan', 'Harga', 'Status']);

            $no = 1;
            foreach ($bookings as $booking) {
                fputcsv($handle, [
                    $no++,
                    $booking->tgl_servis->format('d-m-Y'),
                    $booking->user?->name ?? '-',
                    $booking->merk_motor,
                    $booking->nomor_plat,
                    $booking->service?->nama_layanan ?? '-',
                    $booking->service?->harga ?? 0,
                    $booking->status,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function getChartData(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $count = Booking::whereDate('tgl_servis', $date)->count();
            $data['labels'][] = $date->format('d M');
            $data['data'][] = $count;
        }
        return $data;
    }
}