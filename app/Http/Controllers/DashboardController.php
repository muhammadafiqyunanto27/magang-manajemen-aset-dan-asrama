<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\KamarPenghuni;
use App\Models\JadwalPiket;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Aset
        // Count only assets that have been approved (status = 'disetujui')
        $total_assets = Asset::where('status', 'disetujui')->count();
        // Count only approved assets grouped by kondisi
        // Treat 'sudah diperbaiki' as 'baik' for dashboard summary
        $assets_baik = Asset::where('status', 'disetujui')
            ->whereIn('kondisi', ['baik', 'sudah diperbaiki'])
            ->count();
        $assets_pemeliharaan = Asset::where('status', 'disetujui')->where('kondisi', 'pemeliharaan')->count();
        $assets_rusak = Asset::where('status', 'disetujui')->where('kondisi', 'rusak')->count();

        // Data Kamar (periode tahun ini)
        $periode_start = date('Y');
        $periode_end = date('Y') + 1;
        $kamars = KamarPenghuni::getUniqueKamars($periode_start, $periode_end);

        // Jadwal Piket Hari Ini - sync day naming with JadwalPiket (uses 'Ahad')
        $now = Carbon::now();
        $carbonDayName = $now->locale('id')->dayName; // e.g., 'Minggu','Senin',...
        $todayHari = JadwalPiket::indoDayNameFromCarbon($carbonDayName);
        // Determine bulan and pekan strictly from today's date
        $bulan = (int) $now->month;
        $dayOfMonth = (int) $now->day; // 1..31
        $pekan = (int) floor(($dayOfMonth - 1) / 7) + 1; // 1..5
        if ($pekan > 5) { $pekan = 5; }
        // Query only entries matching today’s hari + computed bulan + pekan
        $today_jadwal = JadwalPiket::with('student')
            ->hari($todayHari)
            ->bulan($bulan)
            ->pekan($pekan)
            ->orderBy('tempat')
            ->get();
        $today = $now->locale('id')->translatedFormat('d F Y');
        $today_label = $todayHari . ', ' . $today;
        $today_meta = [ 'bulan' => $bulan, 'pekan' => $pekan ];
        $range = \App\Models\JadwalPiket::weekRange((int) $now->year, $bulan, $pekan);
        $fmt = function($dt){ return \Carbon\Carbon::instance($dt)->locale('id')->translatedFormat('d F Y'); };
        $today_range_label = sprintf('Pekan %d: %s – %s', $pekan, $fmt($range['start']), $fmt($range['end']));

        return view('admin.dashboard', compact(
            'total_assets',
            'assets_baik',
            'assets_pemeliharaan',
            'assets_rusak',
            'kamars',
            'periode_start',
            'periode_end',
            'today_jadwal',
            'today_label',
            'today_meta',
            'today_range_label'
        ));
    }
}
