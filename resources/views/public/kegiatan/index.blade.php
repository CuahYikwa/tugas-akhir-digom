@extends('layouts.public')

@section('title', 'Data Kegiatan — GKII Daerah Baliem Tengah')

@section('content')
    <div class="page-header-banner">
        <div class="container">
            <span class="badge bg-warning text-dark mb-2">Agenda & Dokumentasi</span>
            <h1 class="fw-bold mb-2">Kegiatan Pelayanan GKII</h1>
            <p class="text-white-50 mb-0">Informasi jadwal ibadah, kegiatan komisi, dan dokumentasi pelayanan di GKII Daerah Baliem Tengah.</p>
        </div>
    </div>

    <section class="section-padding">
        <div class="container">
            <form action="{{ route('public.kegiatan.index') }}" method="GET" class="card-modern p-4 mb-4">
                <div class="row g-3">
                    <div class="col-md-5">
                        <select name="gereja_id" class="form-select">
                            <option value="">-- Semua Penyelenggara (Daerah & 15 Gereja) --</option>
                            <option value="daerah" {{ request('gereja_id') === 'daerah' ? 'selected' : '' }}>Tingkat Daerah / Klasis</option>
                            @foreach($gerejas as $g)
                                <option value="{{ $g->id }}" {{ request('gereja_id') == $g->id ? 'selected' : '' }}>
                                    {{ $g->nama_gereja }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control" placeholder="Cari judul kegiatan, lokasi, atau kategori..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-navy w-100"><i class="fas fa-search me-1"></i> Cari</button>
                    </div>
                </div>
            </form>

            <div class="row g-4">
                @forelse($kegiatans as $k)
                    <div class="col-lg-4 col-md-6">
                        <div class="card-modern h-100 d-flex flex-column">
                            <img src="{{ $k->foto ? asset('storage/' . $k->foto) : 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=800&q=80' }}"
                                 alt="{{ $k->judul }}" class="w-100" style="height: 210px; object-fit: cover;">
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-warning text-dark">{{ $k->kategori }}</span>
                                    <small class="text-muted"><i class="far fa-calendar me-1"></i>{{ $k->tanggal_kegiatan->format('d M Y') }}</small>
                                </div>
                                <h5 class="fw-bold mb-2" style="color: #0F294A;">{{ $k->judul }}</h5>
                                <p class="small text-muted mb-2"><i class="fas fa-location-dot text-warning me-1"></i>{{ $k->lokasi }}</p>
                                <p class="small text-secondary mb-3">{{ Str::limit(strip_tags($k->deskripsi), 110) }}</p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <small class="fw-semibold text-primary">{{ $k->gereja->nama_gereja ?? 'GKII Daerah' }}</small>
                                    <a href="{{ route('public.kegiatan.show', $k->slug) }}" class="btn btn-sm btn-navy">Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center py-5 rounded-4">Belum ada kegiatan yang dipublikasikan.</div>
                    </div>
                @endforelse
            </div>

            <div class="mt-4">{{ $kegiatans->links() }}</div>
        </div>
    </section>
@endsection