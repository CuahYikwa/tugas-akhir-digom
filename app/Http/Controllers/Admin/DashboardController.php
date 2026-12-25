<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Gereja;
use App\Models\Jemaat;
use App\Models\Kegiatan;
use App\Models\Pengurus;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isKlasis = $user->isAdminKlasis();
        $gerejaId = $user->gereja_id;

        // 1. Kartu Statistik Real-time dari Database
        if ($isKlasis) {
            $totalGereja = Gereja::count();
            $totalJemaatDb = Jemaat::count();
            $totalJemaatManual = Gereja::sum('jumlah_jemaat_manual');
            $totalJemaat = $totalJemaatDb > 0 ? $totalJemaatDb : $totalJemaatManual;
            $totalKegiatan = Kegiatan::count();
            $totalPengurus = Pengurus::count();
        } else {
            // Admin Gereja hanya melihat statistik gerejanya sendiri
            $gereja = Gereja::find($gerejaId);
            $totalGereja = $gereja ? 1 : 0;
            $totalJemaat = $gereja ? $gereja->total_jemaat : 0;
            $totalKegiatan = Kegiatan::where('gereja_id', $gerejaId)->count();
            $totalPengurus = Pengurus::where('gereja_id', $gerejaId)->count();
        }

        // 2. Data Grafik 1: Jumlah Jemaat per Gereja (Bar Chart)
        $gerejaList = $isKlasis
            ? Gereja::withCount('jemaat')->orderBy('nama_gereja')->get()
            : Gereja::withCount('jemaat')->where('id', $gerejaId)->get();

        $chartGerejaLabels = $gerejaList->pluck('nama_gereja')->toArray();
        $chartGerejaData = $gerejaList->map(function ($g) {
            return $g->jemaat_count > 0 ? $g->jemaat_count : (int) $g->jumlah_jemaat_manual;
        })->toArray();

        // 3. Data Grafik 2: Perkembangan Kegiatan 6 Bulan Terakhir (Line Chart)
        $chartBulanLabels = [];
        $chartKegiatanData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $chartBulanLabels[] = $date->translatedFormat('M Y');

            $queryKegiatan = Kegiatan::whereYear('tanggal_kegiatan', $date->year)
                ->whereMonth('tanggal_kegiatan', $date->month);

            if (!$isKlasis) {
                $queryKegiatan->where('gereja_id', $gerejaId);
            }

            $chartKegiatanData[] = $queryKegiatan->count();
        }

        // 4. Aktivitas Terbaru (Audit Log)
        $recentLogs = ActivityLog::with('user')
            ->when(!$isKlasis, function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'user',
            'isKlasis',
            'totalGereja',
            'totalJemaat',
            'totalKegiatan',
            'totalPengurus',
            'chartGerejaLabels',
            'chartGerejaData',
            'chartBulanLabels',
            'chartKegiatanData',
            'recentLogs'
        ));
    }
}