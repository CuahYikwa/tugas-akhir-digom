<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Gereja;
use App\Models\Kegiatan;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KegiatanController extends Controller
{
    private function authorizeOwnership(Kegiatan $kegiatan): void
    {
        $user = Auth::user();
        if ($user->isAdminGereja() && $kegiatan->gereja_id !== $user->gereja_id) {
            abort(403, 'Akses Ditolak: Kegiatan ini bukan milik gereja Anda.');
        }
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $isKlasis = $user->isAdminKlasis();

        $gerejas = $isKlasis
            ? Gereja::orderBy('nama_gereja')->get()
            : Gereja::where('id', $user->gereja_id)->get();

        $query = Kegiatan::with('gereja');

        if (!$isKlasis) {
            $query->where('gereja_id', $user->gereja_id);
        } elseif ($request->filled('gereja_id')) {
            if ($request->gereja_id === 'daerah') {
                $query->whereNull('gereja_id');
            } else {
                $query->where('gereja_id', $request->gereja_id);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        $kegiatans = $query->orderByDesc('tanggal_kegiatan')->paginate(12)->withQueryString();

        return view('admin.kegiatan.index', compact('kegiatans', 'gerejas', 'isKlasis'));
    }

    public function create()
    {
        $user = Auth::user();
        $isKlasis = $user->isAdminKlasis();

        $gerejas = $isKlasis
            ? Gereja::orderBy('nama_gereja')->get()
            : Gereja::where('id', $user->gereja_id)->get();

        return view('admin.kegiatan.create', compact('gerejas', 'isKlasis'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'gereja_id'        => ['nullable', 'exists:gerejas,id'],
            'judul'            => ['required', 'string', 'max:200'],
            'kategori'         => ['required', 'string', 'max:100'],
            'tanggal_kegiatan' => ['required', 'date'],
            'waktu_kegiatan'   => ['nullable', 'string', 'max:50'],
            'lokasi'           => ['required', 'string', 'max:150'],
            'deskripsi'        => ['required', 'string'],
            'foto'             => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published'     => ['nullable', 'boolean'],
        ], [
            'judul.required'            => 'Judul kegiatan wajib diisi.',
            'kategori.required'         => 'Kategori kegiatan wajib diisi.',
            'tanggal_kegiatan.required' => 'Tanggal kegiatan wajib diisi.',
            'lokasi.required'           => 'Lokasi kegiatan wajib diisi.',
            'deskripsi.required'        => 'Deskripsi kegiatan wajib diisi.',
            'foto.max'                  => 'Ukuran foto dokumentasi maksimal 2 MB.',
        ]);

        if ($user->isAdminGereja()) {
            $validated['gereja_id'] = $user->gereja_id;
        }

        $validated['slug'] = Str::slug($validated['judul']) . '-' . Str::lower(Str::random(5));
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $path = $file->store('kegiatan', 'public');
            $validated['foto'] = $path;

            Media::create([
                'user_id'   => Auth::id(),
                'judul'     => 'Dokumentasi: ' . $validated['judul'],
                'file_path' => $path,
                'tipe_file' => $file->getClientOriginalExtension(),
                'ukuran_kb' => (int) ceil($file->getSize() / 1024),
            ]);
        }

        $kegiatan = Kegiatan::create($validated);

        ActivityLog::record('CREATE', 'Data Kegiatan', "Menambahkan kegiatan: {$kegiatan->judul}");

        return redirect()->route('admin.kegiatan.index')
            ->with('success', "Kegiatan '{$kegiatan->judul}' berhasil ditambahkan.");
    }

    public function edit(Kegiatan $kegiatan)
    {
        $this->authorizeOwnership($kegiatan);

        $user = Auth::user();
        $isKlasis = $user->isAdminKlasis();

        $gerejas = $isKlasis
            ? Gereja::orderBy('nama_gereja')->get()
            : Gereja::where('id', $user->gereja_id)->get();

        return view('admin.kegiatan.edit', compact('kegiatan', 'gerejas', 'isKlasis'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $this->authorizeOwnership($kegiatan);
        $user = Auth::user();

        $validated = $request->validate([
            'gereja_id'        => ['nullable', 'exists:gerejas,id'],
            'judul'            => ['required', 'string', 'max:200'],
            'kategori'         => ['required', 'string', 'max:100'],
            'tanggal_kegiatan' => ['required', 'date'],
            'waktu_kegiatan'   => ['nullable', 'string', 'max:50'],
            'lokasi'           => ['required', 'string', 'max:150'],
            'deskripsi'        => ['required', 'string'],
            'foto'             => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published'     => ['nullable', 'boolean'],
        ]);

        if ($user->isAdminGereja()) {
            $validated['gereja_id'] = $user->gereja_id;
        }

        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('foto')) {
            if ($kegiatan->foto && Storage::disk('public')->exists($kegiatan->foto)) {
                Storage::disk('public')->delete($kegiatan->foto);
            }
            $validated['foto'] = $request->file('foto')->store('kegiatan', 'public');
        }

        $kegiatan->update($validated);

        ActivityLog::record('UPDATE', 'Data Kegiatan', "Memperbarui kegiatan: {$kegiatan->judul}");

        return redirect()->route('admin.kegiatan.index')
            ->with('success', "Kegiatan '{$kegiatan->judul}' berhasil diperbarui.");
    }

    public function destroy(Kegiatan $kegiatan)
    {
        $this->authorizeOwnership($kegiatan);
        $judul = $kegiatan->judul;

        if ($kegiatan->foto && Storage::disk('public')->exists($kegiatan->foto)) {
            Storage::disk('public')->delete($kegiatan->foto);
        }

        $kegiatan->delete();

        ActivityLog::record('DELETE', 'Data Kegiatan', "Menghapus kegiatan: {$judul}");

        return redirect()->route('admin.kegiatan.index')
            ->with('success', "Kegiatan '{$judul}' berhasil dihapus.");
    }
}