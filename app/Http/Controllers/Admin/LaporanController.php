<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gereja;
use App\Models\Jemaat;
use App\Models\Kegiatan;
use App\Models\Pengurus;
use App\Models\StrukturOrganisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isKlasis = $user->isAdminKlasis();

        $gerejas = $isKlasis
            ? Gereja::withCount([
                'jemaat',
                'jemaat as jemaat_laki_count' => fn ($q) => $q->where('jenis_kelamin', 'L'),
                'jemaat as jemaat_perempuan_count' => fn ($q) => $q->where('jenis_kelamin', 'P'),
                'jemaat as kepala_keluarga_count' => fn ($q) => $q->where('status_keluarga', 'Kepala Keluarga'),
                'kegiatans',
                'pengurus',
            ])->orderBy('id')->get()
            : Gereja::withCount([
                'jemaat',
                'jemaat as jemaat_laki_count' => fn ($q) => $q->where('jenis_kelamin', 'L'),
                'jemaat as jemaat_perempuan_count' => fn ($q) => $q->where('jenis_kelamin', 'P'),
                'jemaat as kepala_keluarga_count' => fn ($q) => $q->where('status_keluarga', 'Kepala Keluarga'),
                'kegiatans',
                'pengurus',
            ])->where('id', $user->gereja_id)->get();

        $kegiatans = Kegiatan::with('gereja')
            ->when(!$isKlasis, fn ($q) => $q->where('gereja_id', $user->gereja_id))
            ->when($request->filled('tahun'), fn ($q) => $q->whereYear('tanggal_kegiatan', $request->tahun))
            ->orderByDesc('tanggal_kegiatan')
            ->get();

        return view('admin.laporan.index', compact('gerejas', 'kegiatans', 'isKlasis'));
    }

    /**
     * Halaman Siap Cetak / PDF untuk Pimpinan GKII Daerah Baliem Tengah.
     */
    public function cetak(Request $request)
    {
        $user = Auth::user();
        $isKlasis = $user->isAdminKlasis();

        $gerejas = $isKlasis
            ? Gereja::withCount([
                'jemaat',
                'jemaat as jemaat_laki_count' => fn ($q) => $q->where('jenis_kelamin', 'L'),
                'jemaat as jemaat_perempuan_count' => fn ($q) => $q->where('jenis_kelamin', 'P'),
                'jemaat as kepala_keluarga_count' => fn ($q) => $q->where('status_keluarga', 'Kepala Keluarga'),
                'kegiatans',
                'pengurus',
            ])->orderBy('id')->get()
            : Gereja::withCount([
                'jemaat',
                'jemaat as jemaat_laki_count' => fn ($q) => $q->where('jenis_kelamin', 'L'),
                'jemaat as jemaat_perempuan_count' => fn ($q) => $q->where('jenis_kelamin', 'P'),
                'jemaat as kepala_keluarga_count' => fn ($q) => $q->where('status_keluarga', 'Kepala Keluarga'),
                'kegiatans',
                'pengurus',
            ])->where('id', $user->gereja_id)->get();

        $kegiatans = Kegiatan::with('gereja')
            ->when(!$isKlasis, fn ($q) => $q->where('gereja_id', $user->gereja_id))
            ->when($request->filled('tahun'), fn ($q) => $q->whereYear('tanggal_kegiatan', $request->tahun))
            ->orderByDesc('tanggal_kegiatan')
            ->get();

        $ketuaDaerah = StrukturOrganisasi::where('tingkat', 'ketua')->first();
        $sekretarisDaerah = StrukturOrganisasi::where('tingkat', 'sekretaris')->orderBy('urutan')->first();

        return view('admin.laporan.cetak', compact(
            'gerejas',
            'kegiatans',
            'isKlasis',
            'ketuaDaerah',
            'sekretarisDaerah'
        ));
    }
}