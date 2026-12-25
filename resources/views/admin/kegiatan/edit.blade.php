@extends('layouts.admin')

@section('title', 'Edit Kegiatan')
@section('page_title', 'Edit Agenda: ' . $kegiatan->judul)

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-sm btn-outline-secondary rounded-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card-admin p-4 p-md-5">
        <form action="{{ route('admin.kegiatan.update', $kegiatan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Judul Kegiatan <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control" value="{{ old('judul', $kegiatan->judul) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Penyelenggara</label>
                    @if($isKlasis)
                        <select name="gereja_id" class="form-select">
                            <option value="">-- Tingkat Daerah / Klasis Baliem Tengah --</option>
                            @foreach($gerejas as $g)
                                <option value="{{ $g->id }}" {{ old('gereja_id', $kegiatan->gereja_id) == $g->id ? 'selected' : '' }}>{{ $g->nama_gereja }}</option>
                            @endforeach
                        </select>
                    @else
                        <input type="text" class="form-control bg-light" value="{{ $kegiatan->gereja->nama_gereja ?? '-' }}" readonly>
                    @endif
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kategori Kegiatan <span class="text-danger">*</span></label>
                    <select name="kategori" class="form-select" required>
                        @foreach(['Ibadah & Pelayanan', 'Pemuda & Remaja', 'Pelayanan Anak', 'Perkaria & Perkawan', 'Penginjilan & Misi', 'Konferensi / Rapat Kerja', 'Diakonia & Sosial'] as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $kegiatan->kategori) === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Kegiatan <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_kegiatan" class="form-control" value="{{ old('tanggal_kegiatan', $kegiatan->tanggal_kegiatan->format('Y-m-d')) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Waktu / Jam</label>
                    <input type="text" name="waktu_kegiatan" class="form-control" value="{{ old('waktu_kegiatan', $kegiatan->waktu_kegiatan) }}">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Lokasi Pelaksanaan <span class="text-danger">*</span></label>
                    <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $kegiatan->lokasi) }}" required>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Deskripsi & Detail Kegiatan <span class="text-danger">*</span></label>
                    <textarea name="deskripsi" rows="5" class="form-control" required>{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Ganti Foto Dokumentasi (Opsional, Maks. 2MB)</label>
                    <input type="file" name="foto" accept="image/*" class="form-control" onchange="previewImage(this, 'previewKegiatanEdit')">
                    <div class="mt-2">
                        <img id="previewKegiatanEdit"
                             src="{{ $kegiatan->foto ? asset('storage/' . $kegiatan->foto) : '#' }}"
                             alt="Foto" class="img-thumbnail rounded-3 {{ $kegiatan->foto ? '' : 'd-none' }}" style="max-height: 170px;">
                    </div>
                </div>

                <div class="col-md-6 d-flex align-items-center">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1"
                               {{ old('is_published', $kegiatan->is_published) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_published">Publikasikan di Website Publik</label>
                    </div>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-light border px-4">Batal</a>
                <button type="submit" class="btn btn-navy px-4"><i class="fas fa-save me-2"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection