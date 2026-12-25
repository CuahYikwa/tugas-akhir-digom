@extends('layouts.admin')

@section('title', 'Tambah Pengurus')
@section('page_title', 'Tambah Data Pengurus Gereja')

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.pengurus.index') }}" class="btn btn-sm btn-outline-secondary rounded-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card-admin p-4 p-md-5">
        <form action="{{ route('admin.pengurus.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Gereja <span class="text-danger">*</span></label>
                    @if($isKlasis)
                        <select name="gereja_id" class="form-select" required>
                            <option value="">-- Pilih Gereja --</option>
                            @foreach($gerejas as $g)
                                <option value="{{ $g->id }}" {{ old('gereja_id') == $g->id ? 'selected' : '' }}>{{ $g->nama_gereja }}</option>
                            @endforeach
                        </select>
                    @else
                        <input type="text" class="form-control bg-light" value="{{ Auth::user()->gereja->nama_gereja ?? '-' }}" readonly>
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Lengkap & Gelar <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pengurus" class="form-control" value="{{ old('nama_pengurus') }}" required>
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-semibold">Jabatan <span class="text-danger">*</span></label>
                    <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan') }}" placeholder="Contoh: Ketua Majelis Jemaat / Sekretaris" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Periode Kepengurusan <span class="text-danger">*</span></label>
                    <input type="text" name="periode" class="form-control" value="{{ old('periode', '2025 - 2030') }}" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Urutan Tampil</label>
                    <input type="number" name="urutan" min="1" class="form-control" value="{{ old('urutan', 1) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Foto Profil (Maks. 2MB)</label>
                    <input type="file" name="foto" accept="image/*" class="form-control" onchange="previewImage(this, 'previewPengurus')">
                    <div class="mt-2">
                        <img id="previewPengurus" src="#" alt="Preview" class="img-thumbnail rounded-circle d-none" style="width:90px;height:90px;object-fit:cover;">
                    </div>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.pengurus.index') }}" class="btn btn-light border px-4">Batal</a>
                <button type="submit" class="btn btn-navy px-4"><i class="fas fa-save me-2"></i> Simpan Pengurus</button>
            </div>
        </form>
    </div>
@endsection