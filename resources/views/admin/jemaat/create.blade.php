@extends('layouts.admin')

@section('title', 'Tambah Data Jemaat')
@section('page_title', 'Tambah Biodata Jemaat Baru')

@section('content')

    <div class="mb-3">
        <a href="{{ route('admin.jemaat.index') }}" class="btn btn-sm btn-outline-secondary rounded-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Data Jemaat
        </a>
    </div>

    <div class="card-admin p-4 p-md-5">
        <form action="{{ route('admin.jemaat.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Gereja Asal <span class="text-danger">*</span></label>
                    @if($isKlasis)
                        <select name="gereja_id" class="form-select @error('gereja_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Gereja Lokal --</option>
                            @foreach($gerejas as $g)
                                <option value="{{ $g->id }}" {{ old('gereja_id') == $g->id ? 'selected' : '' }}>
                                    {{ $g->nama_gereja }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <input type="text" class="form-control bg-light" value="{{ Auth::user()->gereja->nama_gereja ?? '-' }}" readonly>
                    @endif
                    @error('gereja_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nomor Induk / Kode Jemaat <span class="text-danger">*</span></label>
                    <input type="text" name="nomor_induk" class="form-control @error('nomor_induk') is-invalid @enderror"
                           value="{{ old('nomor_induk') }}" placeholder="Contoh: GKII-BT-001" required>
                    @error('nomor_induk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror"
                           value="{{ old('nama_lengkap') }}" required>
                    @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                        <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Status Keluarga <span class="text-danger">*</span></label>
                    <select name="status_keluarga" class="form-select" required>
                        @foreach(['Kepala Keluarga', 'Istri', 'Anak', 'Lainnya'] as $st)
                            <option value="{{ $st }}" {{ old('status_keluarga') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}" placeholder="Wamena">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nomor Telepon / WA</label>
                    <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon') }}" placeholder="0812...">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" class="form-control" placeholder="Alamat tempat tinggal jemaat...">{{ old('alamat') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Foto Jemaat (Opsional, Maks. 2MB)</label>
                    <input type="file" name="foto" accept="image/*" class="form-control" onchange="previewImage(this, 'previewJemaat')">
                    <div class="mt-2">
                        <img id="previewJemaat" src="#" alt="Preview" class="img-thumbnail rounded-circle d-none" style="width:90px;height:90px;object-fit:cover;">
                    </div>
                </div>

                <div class="col-md-6 d-flex align-items-center">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="tampilkan_publik" id="tampilkan_publik" value="1" checked>
                        <label class="form-check-label fw-semibold" for="tampilkan_publik">
                            Tampilkan Nama & Gereja Asal di Direktori Publik
                        </label>
                        <small class="d-block text-muted">No. telepon dan tanggal lahir tetap disembunyikan dari publik.</small>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.jemaat.index') }}" class="btn btn-light border px-4">Batal</a>
                <button type="submit" class="btn btn-navy px-4">
                    <i class="fas fa-save me-2"></i> Simpan Data Jemaat
                </button>
            </div>
        </form>
    </div>

@endsection