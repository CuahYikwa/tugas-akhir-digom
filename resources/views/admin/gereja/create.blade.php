@extends('layouts.admin')

@section('title', 'Tambah Data Gereja')
@section('page_title', 'Tambah Data Gereja GKII Baliem Tengah')

@section('content')

    <div class="mb-3">
        <a href="{{ route('admin.gereja.index') }}" class="btn btn-sm btn-outline-secondary rounded-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Gereja
        </a>
    </div>

    <div class="card-admin p-4 p-md-5">
        <form action="{{ route('admin.gereja.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Gereja <span class="text-danger">*</span></label>
                    <input type="text" name="nama_gereja" class="form-control @error('nama_gereja') is-invalid @enderror"
                           value="{{ old('nama_gereja') }}" placeholder="Contoh: GKII Jemaat ..." required>
                    @error('nama_gereja') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Gembala Sidang</label>
                    <input type="text" name="nama_gembala" class="form-control @error('nama_gembala') is-invalid @enderror"
                           value="{{ old('nama_gembala') }}" placeholder="Contoh: Pdt. ...">
                    @error('nama_gembala') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-8">
                    <label class="form-label fw-semibold">Alamat / Lokasi Gereja</label>
                    <input type="text" name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                           value="{{ old('alamat') }}" placeholder="Distrik / Kampung / Jalan, Wamena">
                    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Estimasi Jumlah Jemaat (Awal)</label>
                    <input type="number" name="jumlah_jemaat_manual" min="0"
                           class="form-control @error('jumlah_jemaat_manual') is-invalid @enderror"
                           value="{{ old('jumlah_jemaat_manual', 0) }}">
                    <small class="text-muted">Otomatis terganti jika biodata jemaat sudah diinput.</small>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Informasi Singkat Gereja</label>
                    <textarea name="informasi_singkat" rows="3" class="form-control"
                              placeholder="Deskripsi singkat profil gereja lokal...">{{ old('informasi_singkat') }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Sejarah Singkat Gereja (Opsional)</label>
                    <textarea name="sejarah_singkat" rows="4" class="form-control"
                              placeholder="Sejarah berdirinya jemaat lokal...">{{ old('sejarah_singkat') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Foto Gedung Gereja (Maks. 2MB)</label>
                    <input type="file" name="foto" accept="image/*" class="form-control @error('foto') is-invalid @enderror"
                           onchange="previewImage(this, 'previewFotoGereja')">
                    @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror

                    <div class="mt-3">
                        <img id="previewFotoGereja" src="#" alt="Preview Foto"
                             class="img-thumbnail rounded-3 d-none" style="max-height: 180px;">
                    </div>
                </div>

                <div class="col-md-6 d-flex align-items-center">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                        <label class="form-check-label fw-semibold" for="is_active">Tampilkan di Halaman Publik</label>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.gereja.index') }}" class="btn btn-light border px-4">Batal</a>
                <button type="submit" class="btn btn-navy px-4">
                    <i class="fas fa-save me-2"></i> Simpan Data Gereja
                </button>
            </div>
        </form>
    </div>

@endsection