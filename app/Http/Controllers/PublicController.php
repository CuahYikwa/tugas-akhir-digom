<?php

namespace App\Http\Controllers;

use App\Models\Gereja;
use App\Models\Jemaat;
use App\Models\Kegiatan;
use App\Models\Pengurus;
use App\Models\StrukturOrganisasi;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Halaman Beranda Utama (Tunggal)
     */
    public function index()
    {
        $settings = WebsiteSetting::pluck('value', 'key')->toArray();

        $totalGereja = Gereja::where('is_active', true)->count();
        $totalJemaatInput = Jemaat::count();
        $totalJemaatManual = Gereja::where('is_active', true)->sum('jumlah_jemaat_manual');
        $totalJemaat = max($totalJemaatInput, $totalJemaatManual);
        $totalKegiatan = Kegiatan::where('is_published', true)->count();

        return view('public.home', compact(
            'settings',
            'totalGereja',
            'totalJemaat',
            'totalKegiatan'
        ));
    }

    /**
     * Halaman Profil Gereja
     */
    public function profilGereja()
    {
        $settings = WebsiteSetting::pluck('value', 'key')->toArray();
        return view('public.tentang.profil', compact('settings'));
    }

    /**
     * Halaman Visi dan Misi
     */
    public function visiMisi()
    {
        $settings = WebsiteSetting::pluck('value', 'key')->toArray();
        return view('public.tentang.visi-misi', compact('settings'));
    }

    /**
     * Halaman Struktur Organisasi Daerah
     */
    public function strukturOrganisasi()
    {
        $settings = WebsiteSetting::pluck('value', 'key')->toArray();
        $ketua = StrukturOrganisasi::where('tingkat', 'ketua')->orderBy('urutan')->get();
        $wakilKetua = StrukturOrganisasi::where('tingkat', 'wakil_ketua')->orderBy('urutan')->get();
        $sekretaris = StrukturOrganisasi::where('tingkat', 'sekretaris')->orderBy('urutan')->get();
        $bendahara = StrukturOrganisasi::where('tingkat', 'bendahara')->orderBy('urutan')->get();
        $ketuaKomisi = StrukturOrganisasi::where('tingkat', 'ketua_komisi')->orderBy('urutan')->get();

        return view('public.tentang.struktur', compact(
            'settings',
            'ketua',
            'wakilKetua',
            'sekretaris',
            'bendahara',
            'ketuaKomisi'
        ));
    }

    /**
     * Halaman Kontak Sekretariat GKII Daerah Baliem Tengah
     */
    public function kontak()
    {
        $settings = WebsiteSetting::pluck('value', 'key')->toArray();
        return view('public.kontak', compact('settings'));
    }

    /**
     * Halaman Daftar 15 Gereja GKII Daerah Baliem Tengah
     */
    public function gerejaIndex(Request $request)
    {
        $settings = WebsiteSetting::pluck('value', 'key')->toArray();
        $query = Gereja::where('is_active', true);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_gereja', 'like', "%{$search}%")
                  ->orWhere('nama_gembala', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        $gerejas = $query->orderBy('id', 'asc')->paginate(15)->withQueryString();

        return view('public.gereja.index', compact('settings', 'gerejas'));
    }

    /**
     * Halaman Detail Satu Gereja
     */
    public function gerejaShow($slug)
    {
        $settings = WebsiteSetting::pluck('value', 'key')->toArray();
        $gereja = Gereja::where('slug', $slug)->firstOrFail();

        $pengurus = Pengurus::where('gereja_id', $gereja->id)
            
            ->orderBy('id', 'asc')
            ->get();

        $kegiatans = Kegiatan::where('gereja_id', $gereja->id)
            ->where('is_published', true)
            ->orderBy('tanggal_kegiatan', 'desc')
            ->limit(6)
            ->get();

        return view('public.gereja.show', compact('settings', 'gereja', 'pengurus', 'kegiatans'));
    }

    /**
     * Halaman Direktori Data Jemaat
     */
    public function jemaatIndex(Request $request)
    {
        $settings = WebsiteSetting::pluck('value', 'key')->toArray();
        $gerejas = Gereja::where('is_active', true)->orderBy('nama_gereja')->get();

        $query = Jemaat::with('gereja');

        if ($request->filled('gereja_id')) {
            $query->where('gereja_id', $request->gereja_id);
        }

        if ($request->filled('status_keanggotaan')) {
            $query->where('status_keanggotaan', $request->status_keanggotaan);
        }

        if ($request->filled('search')) {
            $query->where('nama_lengkap', 'like', '%' . $request->search . '%');
        }

        $jemaats = $query->orderBy('nama_lengkap', 'asc')->paginate(15)->withQueryString();

        return view('public.jemaat.index', compact('settings', 'gerejas', 'jemaats'));
    }

    /**
     * Halaman Data Kegiatan Pelayanan
     */
    public function kegiatanIndex(Request $request)
    {
        $settings = WebsiteSetting::pluck('value', 'key')->toArray();
        $gerejas = Gereja::where('is_active', true)->orderBy('nama_gereja')->get();

        $query = Kegiatan::with('gereja')->where('is_published', true);

        if ($request->filled('gereja_id')) {
            $query->where('gereja_id', $request->gereja_id);
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $kegiatans = $query->orderBy('tanggal_kegiatan', 'desc')->paginate(9)->withQueryString();

        return view('public.kegiatan.index', compact('settings', 'gerejas', 'kegiatans'));
    }

    /**
     * Halaman Detail Kegiatan
     */
    public function kegiatanShow($slug)
    {
        $settings = WebsiteSetting::pluck('value', 'key')->toArray();
        $kegiatan = Kegiatan::with('gereja')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('public.kegiatan.show', compact('settings', 'kegiatan'));
    }

    /**
     * Halaman Data Pengurus Gereja
     */
    public function pengurusIndex(Request $request)
    {
        $settings = WebsiteSetting::pluck('value', 'key')->toArray();
        $gerejas = Gereja::where('is_active', true)->orderBy('nama_gereja')->get();

        $query = Pengurus::with('gereja');

        if ($request->filled('gereja_id')) {
            $query->where('gereja_id', $request->gereja_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }

        $penguruses = $query->orderBy('id', 'asc')->paginate(12)->withQueryString();

        return view('public.pengurus.index', compact('settings', 'gerejas', 'penguruses'));
    }
}