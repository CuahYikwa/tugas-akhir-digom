@extends('layouts.public')

@section('title', $kegiatan->judul . ' — GKII Daerah Baliem Tengah')

@section('content')
    <div class="page-header-banner">
        <div class="container">
            <a href="{{ route('public.kegiatan.index') }}" class="text-warning text-decoration-none small d-inline-block mb-2">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Kegiatan
            </a>
            <div class="mb-2">
                <span class="badge bg-warning text-dark">{{ $kegiatan->kategori }}</span>
                <span class="badge bg-light text-dark ms-1">{{ $kegiatan->gereja->nama_gereja ?? 'Tingkat Daerah / Klasis' }}</span>
            </div>
            <h1 class="fw-bold mb-2">{{ $kegiatan->judul }}</h1>
            <p class="text-white-50 mb-0">
                <i class="far fa-calendar me-2 text-warning"></i>{{ $kegiatan->tanggal_kegiatan->translatedFormat('d F Y') }}
                @if($kegiatan->waktu_kegiatan) | <i class="far fa-clock mx-2 text-warning"></i>{{ $kegiatan->waktu_kegiatan }} @endif
                | <i class="fas fa-location-dot mx-2 text-warning"></i>{{ $kegiatan->lokasi }}
            </p>
        </div>
    </div>

    <section class="section-padding">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card-modern">
                        <img src="{{ $kegiatan->foto ? asset('storage/' . $kegiatan->foto) : 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1200&q=80' }}"
                             alt="{{ $kegiatan->judul }}" class="w-100" style="max-height: 450px; object-fit: cover;">
                        <div class="p-4 p-md-5">
                            <h5 class="fw-bold mb-3" style="color: #0F294A;">Deskripsi Kegiatan</h5>
                            <div class="text-secondary lh-lg" style="white-space: pre-line;">{{ $kegiatan->deskripsi }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card-modern p-4">
                        <h5 class="fw-bold mb-3" style="color: #0F294A;">Kegiatan Lainnya</h5>
                        @forelse($kegiatanLainnya as $lain)
                            <div class="border-bottom pb-3 mb-3">
                                <small class="text-muted d-block">{{ $lain->tanggal_kegiatan->format('d M Y') }}</small>
                                <a href="{{ route('public.kegiatan.show', $lain->slug) }}" class="fw-bold text-decoration-none text-dark">
                                    {{ $lain->judul }}
                                </a>
                            </div>
                        @empty
                            <p class="small text-muted mb-0">Tidak ada kegiatan lainnya.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection