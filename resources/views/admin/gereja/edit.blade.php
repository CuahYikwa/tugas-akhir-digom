@extends('layouts.admin')

@section('title', 'Edit Data Gereja')
@section('page_title', 'Edit Data: ' . $gereja->nama_gereja)

@section('content')

    <div class="mb-3">
        <a href="{{ route('admin.gereja.index') }}" class="btn btn-sm btn-outline-secondary rounded-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Gereja
        </a>
    </div>

    <div class="card-admin p-4 p-md-5">
        <form action="{{ route('admin.gereja.update', $gereja->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Gereja <span class="text-danger">*</span></label>
                    <input type="text" name="nama_gereja" class="form-control @error('nama_gereja') is-invalid @enderror"
                           value="{{ old('nama_gereja', $gereja->nama_gereja) }}" required>
                    @error('nama_gereja') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Gembala Sidang</label>
                    <input type="text" name="nama_gembala" class="form-control @error('nama_gembala') is-invalid @enderror"
                           value="{{ old('nama_gembala', $gereja->nama_gembala) }}">
                    @error('nama_gembala') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-8">
                    <label class="form-label fw-semibold">Alamat / Lokasi Gereja</label>
                    <input type="text" name="alamat" class="form-control"
                           value="{{ old('alamat', $gereja->alamat) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Estimasi Jumlah Jemaat (Manual)</label>
                    <input type="number" name="jumlah_jemaat_manual" min="0" class="form-control"
                           value="{{ old('jumlah_jemaat_manual', $gereja->jumlah_jemaat_manual) }}">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Informasi Singkat Gereja</label>
                    <textarea name="informasi_singkat" rows="3" class="form-control">{{ old('informasi_singkat', $gereja->informasi_singkat) }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Sejarah Singkat Gereja (Opsional)</label>
                    <textarea name="sejarah_singkat" rows="4" class="form-control">{{ old('sejarah_singkat', $gereja->sejarah_singkat) }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Ganti Foto Gedung Gereja (Opsional, Maks. 2MB)</label>
                    <input type="file" name="foto" accept="image/*" class="form-control @error('foto') is-invalid @enderror"
                           onchange="previewImage(this, 'previewFotoGerejaEdit')">
                    @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror

                    <div class="mt-3">
                        <img id="previewFotoGerejaEdit"
                             src="{{ $gereja->foto ? asset('storage/' . $gereja->foto) : '#' }}"
                             alt="Foto Gereja"
                             class="img-thumbnail rounded-3 {{ $gereja->foto ? '' : 'd-none' }}"
                             style="max-height: 180px;">
                    </div>
                </div>

                <div class="col-md-6 d-flex align-items-center">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                               {{ old('is_active', $gereja->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_active">Tampilkan di Halaman Publik</label>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.gereja.index') }}" class="btn btn-light border px-4">Batal</a>
                <button type="submit" class="btn btn-navy px-4">
                    <i class="fas fa-save me-2"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

@endsection