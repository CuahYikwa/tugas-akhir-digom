@extends('layouts.admin')

@section('title', 'Tambah Jabatan Struktur')
@section('page_title', 'Tambah Pejabat Struktur Organisasi')

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.struktur.index') }}" class="btn btn-sm btn-outline-secondary rounded-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card-admin p-4 p-md-5">
        <form action="{{ route('admin.struktur.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-4">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tingkat Hierarki Bagan <span class="text-danger">*</span></label>
                    <select name="tingkat" class="form-select" required>
                        <option value="ketua">Level 1 — Ketua</option>
                        <option value="wakil_ketua">Level 2 — Wakil Ketua</option>
                        <option value="sekretaris">Level 3 — Sekretaris</option>
                        <option value="bendahara">Level 3 — Bendahara</option>
                        <option value="ketua_komisi" selected>Level 4 — Ketua Komisi</option>
                    </select>
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-semibold">Nama Jabatan <span class="text-danger">*</span></label>
                    <input type="text" name="jabatan" class="form-control" placeholder="Contoh: Ketua Komisi Pemuda" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Urutan Tampil <span class="text-danger">*</span></label>
                    <input type="number" name="urutan" min="1" class="form-control" value="1" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Pejabat & Gelar <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pejabat" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Terkait Komisi (Opsional)</label>
                    <select name="komisi_id" class="form-select">
                        <option value="">-- Tidak Terikat Komisi Tertentu --</option>
                        @foreach($komisis as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_komisi }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Foto Pejabat (Opsional, Maks. 2MB)</label>
                    <input type="file" name="foto" accept="image/*" class="form-control" onchange="previewImage(this, 'previewStruktur')">
                    <div class="mt-2">
                        <img id="previewStruktur" src="#" class="img-thumbnail rounded-circle d-none" style="width:80px;height:80px;object-fit:cover;">
                    </div>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.struktur.index') }}" class="btn btn-light border px-4">Batal</a>
                <button type="submit" class="btn btn-navy px-4"><i class="fas fa-save me-2"></i> Simpan</button>
            </div>
        </form>
    </div>
@endsection