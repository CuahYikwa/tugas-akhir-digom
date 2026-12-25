<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Komisi;
use App\Models\StrukturOrganisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StrukturOrganisasiController extends Controller
{
    public function index(Request $request)
    {
        $query = StrukturOrganisasi::with('komisi');

        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_pejabat', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }

        $strukturs = $query->orderByRaw("FIELD(tingkat, 'ketua', 'wakil_ketua', 'sekretaris', 'bendahara', 'ketua_komisi')")
            ->orderBy('urutan')
            ->get();

        return view('admin.struktur.index', compact('strukturs'));
    }

    public function create()
    {
        $komisis = Komisi::orderBy('urutan')->get();
        return view('admin.struktur.create', compact('komisis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tingkat'      => ['required', 'in:ketua,wakil_ketua,sekretaris,bendahara,ketua_komisi'],
            'komisi_id'    => ['nullable', 'exists:komisi,id'],
            'jabatan'      => ['required', 'string', 'max:150'],
            'nama_pejabat' => ['required', 'string', 'max:150'],
            'urutan'       => ['required', 'integer', 'min:1'],
            'foto'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('struktur', 'public');
        }

        $item = StrukturOrganisasi::create($validated);

        ActivityLog::record('CREATE', 'Struktur Organisasi', "Menambahkan jabatan {$item->jabatan}: {$item->nama_pejabat}");

        return redirect()->route('admin.struktur.index')
            ->with('success', "Jabatan {$item->jabatan} berhasil ditambahkan.");
    }

    public function edit(StrukturOrganisasi $struktur)
    {
        $komisis = Komisi::orderBy('urutan')->get();
        return view('admin.struktur.edit', compact('struktur', 'komisis'));
    }

    public function update(Request $request, StrukturOrganisasi $struktur)
    {
        $validated = $request->validate([
            'tingkat'      => ['required', 'in:ketua,wakil_ketua,sekretaris,bendahara,ketua_komisi'],
            'komisi_id'    => ['nullable', 'exists:komisi,id'],
            'jabatan'      => ['required', 'string', 'max:150'],
            'nama_pejabat' => ['required', 'string', 'max:150'],
            'urutan'       => ['required', 'integer', 'min:1'],
            'foto'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($struktur->foto && Storage::disk('public')->exists($struktur->foto)) {
                Storage::disk('public')->delete($struktur->foto);
            }
            $validated['foto'] = $request->file('foto')->store('struktur', 'public');
        }

        $struktur->update($validated);

        ActivityLog::record('UPDATE', 'Struktur Organisasi', "Memperbarui jabatan {$struktur->jabatan}: {$struktur->nama_pejabat}");

        return redirect()->route('admin.struktur.index')
            ->with('success', "Struktur organisasi {$struktur->jabatan} berhasil diperbarui.");
    }

    public function destroy(StrukturOrganisasi $struktur)
    {
        $label = "{$struktur->jabatan} ({$struktur->nama_pejabat})";

        if ($struktur->foto && Storage::disk('public')->exists($struktur->foto)) {
            Storage::disk('public')->delete($struktur->foto);
        }

        $struktur->delete();

        ActivityLog::record('DELETE', 'Struktur Organisasi', "Menghapus jabatan {$label}");

        return redirect()->route('admin.struktur.index')
            ->with('success', "Data {$label} berhasil dihapus.");
    }
}