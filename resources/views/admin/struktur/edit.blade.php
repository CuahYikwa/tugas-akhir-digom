@extends('layouts.admin')

@section('title', 'Edit Struktur Organisasi')
@section('page_title', 'Edit Pejabat: ' . $struktur->nama_pejabat)

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.struktur.index') }}" class="btn btn-sm btn-outline-secondary rounded-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card-admin p-4 p-md-5">
        <form action="{{ route('admin.struktur.update', $struktur->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-4">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tingkat Hierarki Bagan <span class="text-danger">*</span></label>
                    <select name="tingkat" class="form-select" required>
                        @foreach(['ketua' => 'Level 1 — Ketua', 'wakil_ketua' => 'Level 2 — Wakil Ketua', 'sekretaris' => 'Level 3 — Sekretaris', 'bendahara' => 'Level 3 — Bendahara', 'ketua_komisi' => 'Level 4 — Ketua Komisi'] as $val => $lbl)
                            <option value="{{ $val }}" {{ old('tingkat', $struktur->tingkat) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-semibold">Nama Jabatan <span class="text-danger">*</span></label>
                    <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $struktur->jabatan) }}" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Urutan Tampil <span class="text-danger">*</span></label>
                    <input type="number" name="urutan" min="1" class="form-control" value="{{ old('urutan', $struktur->urutan) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Pejabat & Gelar <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pejabat" class="form-control" value="{{ old('nama_pejabat', $struktur->nama_pejabat) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Terkait Komisi (Opsional)</label>
                    <select name="komisi_id" class="form-select">
                        <option value="">-- Tidak Terikat Komisi Tertentu --</option>
                        @foreach($komisis as $k)
                            <option value="{{ $k->id }}" {{ old('komisi_id', $struktur->komisi_id) == $k->id ? 'selected' : '' }}>{{ $k->nama_komisi }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Ganti Foto Pejabat (Opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="form-control" onchange="previewImage(this, 'previewStrukturEdit')">
                    <div class="mt-2">
                        <img id="previewStrukturEdit"
                             src="{{ $struktur->foto ? asset('storage/' . $struktur->foto) : '#' }}"
                             class="img-thumbnail rounded-circle {{ $struktur->foto ? '' : 'd-none' }}" style="width:80px;height:80px;object-fit:cover;">
                    </div>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.struktur.index') }}" class="btn btn-light border px-4">Batal</a>
                <button type="submit" class="btn btn-navy px-4"><i class="fas fa-save me-2"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection