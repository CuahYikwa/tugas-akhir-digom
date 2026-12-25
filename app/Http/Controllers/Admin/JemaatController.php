<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Gereja;
use App\Models\Jemaat;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JemaatController extends Controller
{
    /**
     * Memastikan Admin Gereja hanya mengakses data jemaat gerejanya sendiri.
     */
    private function authorizeGerejaOwnership(Jemaat $jemaat): void
    {
        $user = Auth::user();
        if ($user->isAdminGereja() && $jemaat->gereja_id !== $user->gereja_id) {
            abort(403, 'Akses Ditolak: Data jemaat ini bukan milik gereja Anda.');
        }
    }

    /**
     * Menampilkan daftar data jemaat dengan pencarian, filter gereja, dan pagination.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $isKlasis = $user->isAdminKlasis();

        $gerejas = $isKlasis
            ? Gereja::orderBy('nama_gereja')->get()
            : Gereja::where('id', $user->gereja_id)->get();

        $query = Jemaat::with('gereja');

        if (!$isKlasis) {
            $query->where('gereja_id', $user->gereja_id);
        } elseif ($request->filled('gereja_id')) {
            $query->where('gereja_id', $request->gereja_id);
        }

        if ($request->filled('status_keluarga')) {
            $query->where('status_keluarga', $request->status_keluarga);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nomor_induk', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%")
                  ->orWhere('no_telepon', 'like', "%{$search}%");
            });
        }

        $jemaats = $query->orderBy('nama_lengkap')->paginate(15)->withQueryString();

        return view('admin.jemaat.index', compact('jemaats', 'gerejas', 'isKlasis'));
    }

    /**
     * Menampilkan formulir tambah jemaat.
     */
    public function create()
    {
        $user = Auth::user();
        $isKlasis = $user->isAdminKlasis();

        $gerejas = $isKlasis
            ? Gereja::orderBy('nama_gereja')->get()
            : Gereja::where('id', $user->gereja_id)->get();

        return view('admin.jemaat.create', compact('gerejas', 'isKlasis'));
    }

    /**
     * Menyimpan data jemaat baru ke database.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'gereja_id'        => [$user->isAdminKlasis() ? 'required' : 'nullable', 'exists:gerejas,id'],
            'nomor_induk'      => ['required', 'string', 'max:50', 'unique:jemaat,nomor_induk'],
            'nama_lengkap'     => ['required', 'string', 'max:150'],
            'jenis_kelamin'    => ['required', 'in:L,P'],
            'tempat_lahir'     => ['nullable', 'string', 'max:100'],
            'tanggal_lahir'    => ['nullable', 'date'],
            'alamat'           => ['nullable', 'string'],
            'status_keluarga'  => ['required', 'in:Kepala Keluarga,Istri,Anak,Lainnya'],
            'no_telepon'       => ['nullable', 'string', 'max:25'],
            'foto'             => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tampilkan_publik' => ['nullable', 'boolean'],
        ], [
            'gereja_id.required'   => 'Gereja asal wajib dipilih.',
            'nomor_induk.required' => 'Nomor induk / kode jemaat wajib diisi.',
            'nomor_induk.unique'   => 'Nomor induk jemaat sudah terdaftar.',
            'nama_lengkap.required'=> 'Nama lengkap jemaat wajib diisi.',
            'jenis_kelamin.required'=> 'Jenis kelamin wajib dipilih.',
            'foto.image'           => 'File foto harus berupa gambar.',
            'foto.max'             => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Paksa gereja_id sesuai akun jika Admin Gereja
        if ($user->isAdminGereja()) {
            $validated['gereja_id'] = $user->gereja_id;
        }

        $validated['tampilkan_publik'] = $request->boolean('tampilkan_publik');

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $path = $file->store('jemaat', 'public');
            $validated['foto'] = $path;

            Media::create([
                'user_id'   => Auth::id(),
                'judul'     => 'Foto Jemaat: ' . $validated['nama_lengkap'],
                'file_path' => $path,
                'tipe_file' => $file->getClientOriginalExtension(),
                'ukuran_kb' => (int) ceil($file->getSize() / 1024),
            ]);
        }

        $jemaat = Jemaat::create($validated);

        ActivityLog::record('CREATE', 'Data Jemaat', "Menambahkan jemaat: {$jemaat->nama_lengkap} ({$jemaat->nomor_induk})");

        return redirect()->route('admin.jemaat.index')
            ->with('success', "Data jemaat {$jemaat->nama_lengkap} berhasil ditambahkan.");
    }

    /**
     * Menampilkan formulir edit jemaat.
     */
    public function edit(Jemaat $jemaat)
    {
        $this->authorizeGerejaOwnership($jemaat);

        $user = Auth::user();
        $isKlasis = $user->isAdminKlasis();

        $gerejas = $isKlasis
            ? Gereja::orderBy('nama_gereja')->get()
            : Gereja::where('id', $user->gereja_id)->get();

        return view('admin.jemaat.edit', compact('jemaat', 'gerejas', 'isKlasis'));
    }

    /**
     * Memperbarui data jemaat di database.
     */
    public function update(Request $request, Jemaat $jemaat)
    {
        $this->authorizeGerejaOwnership($jemaat);
        $user = Auth::user();

        $validated = $request->validate([
            'gereja_id'        => [$user->isAdminKlasis() ? 'required' : 'nullable', 'exists:gerejas,id'],
            'nomor_induk'      => ['required', 'string', 'max:50', 'unique:jemaat,nomor_induk,' . $jemaat->id],
            'nama_lengkap'     => ['required', 'string', 'max:150'],
            'jenis_kelamin'    => ['required', 'in:L,P'],
            'tempat_lahir'     => ['nullable', 'string', 'max:100'],
            'tanggal_lahir'    => ['nullable', 'date'],
            'alamat'           => ['nullable', 'string'],
            'status_keluarga'  => ['required', 'in:Kepala Keluarga,Istri,Anak,Lainnya'],
            'no_telepon'       => ['nullable', 'string', 'max:25'],
            'foto'             => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tampilkan_publik' => ['nullable', 'boolean'],
        ]);

        if ($user->isAdminGereja()) {
            $validated['gereja_id'] = $user->gereja_id;
        }

        $validated['tampilkan_publik'] = $request->boolean('tampilkan_publik');

        if ($request->hasFile('foto')) {
            if ($jemaat->foto && Storage::disk('public')->exists($jemaat->foto)) {
                Storage::disk('public')->delete($jemaat->foto);
            }

            $file = $request->file('foto');
            $path = $file->store('jemaat', 'public');
            $validated['foto'] = $path;
        }

        $jemaat->update($validated);

        ActivityLog::record('UPDATE', 'Data Jemaat', "Memperbarui jemaat: {$jemaat->nama_lengkap} ({$jemaat->nomor_induk})");

        return redirect()->route('admin.jemaat.index')
            ->with('success', "Data jemaat {$jemaat->nama_lengkap} berhasil diperbarui.");
    }

    /**
     * Menghapus data jemaat.
     */
    public function destroy(Jemaat $jemaat)
    {
        $this->authorizeGerejaOwnership($jemaat);

        $nama = $jemaat->nama_lengkap;
        $nik = $jemaat->nomor_induk;

        if ($jemaat->foto && Storage::disk('public')->exists($jemaat->foto)) {
            Storage::disk('public')->delete($jemaat->foto);
        }

        $jemaat->delete();

        ActivityLog::record('DELETE', 'Data Jemaat', "Menghapus jemaat: {$nama} ({$nik})");

        return redirect()->route('admin.jemaat.index')
            ->with('success', "Data jemaat {$nama} berhasil dihapus.");
    }
}