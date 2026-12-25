@extends('layouts.admin')

@section('title', 'Data Kegiatan')
@section('page_title', 'Manajemen Agenda & Kegiatan Gereja')

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <span class="text-muted small">Total Agenda: <strong>{{ $kegiatans->total() }}</strong> Kegiatan</span>
        <a href="{{ route('admin.kegiatan.create') }}" class="btn btn-navy px-4 py-2">
            <i class="fas fa-calendar-plus me-2"></i> Tambah Kegiatan
        </a>
    </div>

    <!-- Filter -->
    <div class="card-admin p-3 mb-4">
        <form action="{{ route('admin.kegiatan.index') }}" method="GET" class="row g-2">
            @if($isKlasis)
                <div class="col-md-4">
                    <select name="gereja_id" class="form-select">
                        <option value="">-- Semua Penyelenggara --</option>
                        <option value="daerah" {{ request('gereja_id') === 'daerah' ? 'selected' : '' }}>Tingkat Daerah / Klasis</option>
                        @foreach($gerejas as $g)
                            <option value="{{ $g->id }}" {{ request('gereja_id') == $g->id ? 'selected' : '' }}>{{ $g->nama_gereja }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="{{ $isKlasis ? 'col-md-5' : 'col-md-9' }}">
                <input type="text" name="search" class="form-control" placeholder="Cari judul, lokasi, atau kategori..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-navy flex-grow-1"><i class="fas fa-search me-1"></i> Cari</button>
                @if(request()->hasAny(['gereja_id', 'search']))
                    <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-admin overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead style="background-color: #0F294A; color: #FFFFFF;">
                    <tr>
                        <th class="py-3 ps-4">Kegiatan</th>
                        <th class="py-3">Kategori</th>
                        <th class="py-3">Tanggal & Lokasi</th>
                        <th class="py-3">Penyelenggara</th>
                        <th class="py-3 text-center">Publikasi</th>
                        <th class="py-3 pe-4 text-end" width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kegiatans as $k)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $k->foto ? asset('storage/' . $k->foto) : 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=200&q=80' }}"
                                         alt="{{ $k->judul }}" class="rounded-3 border" width="56" height="42" style="object-fit: cover;">
                                    <div class="fw-bold text-dark">{{ $k->judul }}</div>
                                </div>
                            </td>
                            <td><span class="badge bg-warning text-dark">{{ $k->kategori }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $k->tanggal_kegiatan->format('d M Y') }}</div>
                                <small class="text-muted">{{ $k->lokasi }}</small>
                            </td>
                            <td>{{ $k->gereja->nama_gereja ?? 'Tingkat Daerah / Klasis' }}</td>
                            <td class="text-center">
                                @if($k->is_published)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Publik</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border">Draft</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end text-nowrap">
                                <a href="{{ route('public.kegiatan.show', $k->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('admin.kegiatan.edit', $k->id) }}" class="btn btn-sm btn-warning text-dark"><i class="fas fa-pen-to-square"></i></a>
                                <form action="{{ route('admin.kegiatan.destroy', $k->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus kegiatan {{ $k->judul }}?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada data kegiatan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $kegiatans->links() }}</div>
@endsection