<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Gereja;
use App\Models\Pengurus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengurusController extends Controller
{
    private function authorizeOwnership(Pengurus $pengurus): void
    {
        $user = Auth::user();
        if ($user->isAdminGereja() && $pengurus->gereja_id !== $user->gereja_id) {
            abort(403, 'Akses Ditolak: Data pengurus ini bukan milik gereja Anda.');
        }
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $isKlasis = $user->isAdminKlasis();

        $gerejas = $isKlasis
            ? Gereja::orderBy('nama_gereja')->get()
            : Gereja::where('id', $user->gereja_id)->get();

        $query = Pengurus::with('gereja');

        if (!$isKlasis) {
            $query->where('gereja_id', $user->gereja_id);
        } elseif ($request->filled('gereja_id')) {
            $query->where('gereja_id', $request->gereja_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_pengurus', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%")
                  ->orWhere('periode', 'like', "%{$search}%");
            });
        }

        $penguruses = $query->orderBy('gereja_id')->orderBy('urutan')->paginate(15)->withQueryString();

        return view('admin.pengurus.index', compact('penguruses', 'gerejas', 'isKlasis'));
    }

    public function create()
    {
        $user = Auth::user();
        $isKlasis = $user->isAdminKlasis();

        $gerejas = $isKlasis
            ? Gereja::orderBy('nama_gereja')->get()
            : Gereja::where('id', $user->gereja_id)->get();

        return view('admin.pengurus.create', compact('gerejas', 'isKlasis'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'gereja_id'     => [$user->isAdminKlasis() ? 'required' : 'nullable', 'exists:gerejas,id'],
            'nama_pengurus' => ['required', 'string', 'max:150'],
            'jabatan'       => ['required', 'string', 'max:120'],
            'periode'       => ['required', 'string', 'max:50'],
            'urutan'        => ['nullable', 'integer', 'min:1'],
            'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'gereja_id.required'     => 'Gereja wajib dipilih.',
            'nama_pengurus.required' => 'Nama pengurus wajib diisi.',
            'jabatan.required'       => 'Jabatan wajib diisi.',
            'periode.required'       => 'Periode kepengurusan wajib diisi.',
        ]);

        if ($user->isAdminGereja()) {
            $validated['gereja_id'] = $user->gereja_id;
        }

        $validated['urutan'] = $validated['urutan'] ?? 1;

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('pengurus', 'public');
        }

        $pengurus = Pengurus::create($validated);

        ActivityLog::record('CREATE', 'Data Pengurus', "Menambahkan pengurus: {$pengurus->nama_pengurus} ({$pengurus->jabatan})");

        return redirect()->route('admin.pengurus.index')
            ->with('success', "Data pengurus {$pengurus->nama_pengurus} berhasil ditambahkan.");
    }

    public function edit(Pengurus $pengurus)
    {
        $this->authorizeOwnership($pengurus);

        $user = Auth::user();
        $isKlasis = $user->isAdminKlasis();

        $gerejas = $isKlasis
            ? Gereja::orderBy('nama_gereja')->get()
            : Gereja::where('id', $user->gereja_id)->get();

        return view('admin.pengurus.edit', compact('pengurus', 'gerejas', 'isKlasis'));
    }

    public function update(Request $request, Pengurus $pengurus)
    {
        $this->authorizeOwnership($pengurus);
        $user = Auth::user();

        $validated = $request->validate([
            'gereja_id'     => [$user->isAdminKlasis() ? 'required' : 'nullable', 'exists:gerejas,id'],
            'nama_pengurus' => ['required', 'string', 'max:150'],
            'jabatan'       => ['required', 'string', 'max:120'],
            'periode'       => ['required', 'string', 'max:50'],
            'urutan'        => ['nullable', 'integer', 'min:1'],
            'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($user->isAdminGereja()) {
            $validated['gereja_id'] = $user->gereja_id;
        }

        $validated['urutan'] = $validated['urutan'] ?? 1;

        if ($request->hasFile('foto')) {
            if ($pengurus->foto && Storage::disk('public')->exists($pengurus->foto)) {
                Storage::disk('public')->delete($pengurus->foto);
            }
            $validated['foto'] = $request->file('foto')->store('pengurus', 'public');
        }

        $pengurus->update($validated);

        ActivityLog::record('UPDATE', 'Data Pengurus', "Memperbarui pengurus: {$pengurus->nama_pengurus}");

        return redirect()->route('admin.pengurus.index')
            ->with('success', "Data pengurus {$pengurus->nama_pengurus} berhasil diperbarui.");
    }

    public function destroy(Pengurus $pengurus)
    {
        $this->authorizeOwnership($pengurus);
        $nama = $pengurus->nama_pengurus;

        if ($pengurus->foto && Storage::disk('public')->exists($pengurus->foto)) {
            Storage::disk('public')->delete($pengurus->foto);
        }

        $pengurus->delete();

        ActivityLog::record('DELETE', 'Data Pengurus', "Menghapus pengurus: {$nama}");

        return redirect()->route('admin.pengurus.index')
            ->with('success', "Data pengurus {$nama} berhasil dihapus.");
    }
}