<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Gereja;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GerejaController extends Controller
{
    /**
     * Menampilkan daftar 15 Gereja GKII Daerah Baliem Tengah.
     */
    public function index(Request $request)
    {
        $query = Gereja::withCount(['jemaat', 'kegiatans', 'pengurus']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_gereja', 'like', "%{$search}%")
                  ->orWhere('nama_gembala', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        $gerejas = $query->orderBy('id')->paginate(15)->withQueryString();
        $totalTerdaftar = Gereja::count();

        return view('admin.gereja.index', compact('gerejas', 'totalTerdaftar'));
    }

    /**
     * Menampilkan form tambah gereja baru.
     */
    public function create()
    {
        return view('admin.gereja.create');
    }

    /**
     * Menyimpan data gereja baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_gereja'          => ['required', 'string', 'max:150', 'unique:gerejas,nama_gereja'],
            'nama_gembala'         => ['nullable', 'string', 'max:150'],
            'alamat'               => ['nullable', 'string'],
            'informasi_singkat'    => ['nullable', 'string'],
            'sejarah_singkat'      => ['nullable', 'string'],
            'jumlah_jemaat_manual' => ['nullable', 'integer', 'min:0'],
            'foto'                 => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active'            => ['nullable', 'boolean'],
        ], [
            'nama_gereja.required' => 'Nama gereja wajib diisi.',
            'nama_gereja.unique'   => 'Nama gereja tersebut sudah terdaftar.',
            'foto.image'           => 'File yang diunggah harus berupa gambar.',
            'foto.mimes'           => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max'             => 'Ukuran foto maksimal 2 MB.',
        ]);

        $validated['slug'] = Str::slug($validated['nama_gereja']);
        $validated['jumlah_jemaat_manual'] = $validated['jumlah_jemaat_manual'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $path = $file->store('gereja', 'public');
            $validated['foto'] = $path;

            Media::create([
                'user_id'   => Auth::id(),
                'judul'     => 'Foto ' . $validated['nama_gereja'],
                'file_path' => $path,
                'tipe_file' => $file->getClientOriginalExtension(),
                'ukuran_kb' => (int) ceil($file->getSize() / 1024),
            ]);
        }

        $gereja = Gereja::create($validated);

        ActivityLog::record('CREATE', '15 Gereja', "Menambahkan data gereja: {$gereja->nama_gereja}");

        return redirect()->route('admin.gereja.index')
            ->with('success', "Data {$gereja->nama_gereja} berhasil ditambahkan.");
    }

    /**
     * Menampilkan form edit gereja.
     */
    public function edit(Gereja $gereja)
    {
        return view('admin.gereja.edit', compact('gereja'));
    }

    /**
     * Memperbarui data gereja di database.
     */
    public function update(Request $request, Gereja $gereja)
    {
        $validated = $request->validate([
            'nama_gereja'          => ['required', 'string', 'max:150', 'unique:gerejas,nama_gereja,' . $gereja->id],
            'nama_gembala'         => ['nullable', 'string', 'max:150'],
            'alamat'               => ['nullable', 'string'],
            'informasi_singkat'    => ['nullable', 'string'],
            'sejarah_singkat'      => ['nullable', 'string'],
            'jumlah_jemaat_manual' => ['nullable', 'integer', 'min:0'],
            'foto'                 => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active'            => ['nullable', 'boolean'],
        ], [
            'nama_gereja.required' => 'Nama gereja wajib diisi.',
            'nama_gereja.unique'   => 'Nama gereja sudah digunakan oleh gereja lain.',
            'foto.image'           => 'File harus berupa gambar.',
            'foto.mimes'           => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max'             => 'Ukuran foto maksimal 2 MB.',
        ]);

        $validated['slug'] = Str::slug($validated['nama_gereja']);
        $validated['jumlah_jemaat_manual'] = $validated['jumlah_jemaat_manual'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('foto')) {
            if ($gereja->foto && Storage::disk('public')->exists($gereja->foto)) {
                Storage::disk('public')->delete($gereja->foto);
            }

            $file = $request->file('foto');
            $path = $file->store('gereja', 'public');
            $validated['foto'] = $path;

            Media::create([
                'user_id'   => Auth::id(),
                'judul'     => 'Update Foto ' . $validated['nama_gereja'],
                'file_path' => $path,
                'tipe_file' => $file->getClientOriginalExtension(),
                'ukuran_kb' => (int) ceil($file->getSize() / 1024),
            ]);
        }

        $gereja->update($validated);

        ActivityLog::record('UPDATE', '15 Gereja', "Memperbarui data gereja: {$gereja->nama_gereja}");

        return redirect()->route('admin.gereja.index')
            ->with('success', "Data {$gereja->nama_gereja} berhasil diperbarui.");
    }

    /**
     * Menghapus data gereja beserta file fotonya.
     */
    public function destroy(Gereja $gereja)
    {
        $nama = $gereja->nama_gereja;

        if ($gereja->foto && Storage::disk('public')->exists($gereja->foto)) {
            Storage::disk('public')->delete($gereja->foto);
        }

        $gereja->delete();

        ActivityLog::record('DELETE', '15 Gereja', "Menghapus data gereja: {$nama}");

        return redirect()->route('admin.gereja.index')
            ->with('success', "Data {$nama} berhasil dihapus.");
    }
}