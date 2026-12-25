@extends('layouts.public')

@section('title', $gereja->nama_gereja . ' — GKII Daerah Baliem Tengah')

@section('content')

    @php
        $fotoGereja = 'https://images.unsplash.com/photo-1548625149-fc4a29cf7092?auto=format&fit=crop&w=1200&q=80';
        if (!empty($gereja->foto)) {
            if (file_exists(public_path($gereja->foto))) {
                $fotoGereja = asset($gereja->foto);
            } elseif (file_exists(public_path('storage/' . $gereja->foto))) {
                $fotoGereja = asset('storage/' . $gereja->foto);
            }
        }
        $jumlahJemaat = $gereja->total_jemaat ?? $gereja->jumlah_jemaat_manual ?? 0;
    @endphp

    <!-- HEADER DETAIL GEREJA -->
    <div class="page-header-banner" style="padding-top: 7.5rem;">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-warning text-decoration-none">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('public.gereja.index') }}" class="text-warning text-decoration-none">15 Gereja Baliem Tengah</a></li>
                    <li class="breadcrumb-item active text-white-50" aria-current="page">{{ $gereja->nama_gereja }}</li>
                </ol>
            </nav>

            <span class="badge bg-warning text-dark mb-2">Profil Jemaat Lokal</span>
            <h1 class="fw-bold mb-2">{{ $gereja->nama_gereja }}</h1>
            <p class="text-white-50 mb-0">
                <i class="fas fa-location-dot text-warning me-2"></i>{{ $gereja->alamat ?? 'Wilayah Pelayanan GKII Daerah Baliem Tengah' }}
            </p>
        </div>
    </div>

    <!-- KONTEN PROFIL GEREJA -->
    <section class="section-padding" style="background-color: var(--bg-light);">
        <div class="container">
            <div class="row g-4 mb-5">
                <!-- Foto & Deskripsi -->
                <div class="col-lg-8" data-aos="fade-up">
                    <div class="card-modern overflow-hidden">
                        <img src="{{ $fotoGereja }}" alt="{{ $gereja->nama_gereja }}" class="w-100" style="max-height: 400px; object-fit: cover;">
                        <div class="p-4 p-md-5">
                            <h4 class="fw-bold mb-3" style="color: #0F294A;">Tentang {{ $gereja->nama_gereja }}</h4>
                            <div class="text-secondary lh-lg" style="white-space: pre-line;">
                                {{ $gereja->deskripsi ?? 'Merupakan salah satu jemaat lokal yang tergabung dalam pelayanan Gereja Kemah Injil Indonesia (GKII) Daerah Baliem Tengah.' }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kartu Ringkasan Informasi -->
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-modern p-4 border-top border-4 border-warning mb-4">
                        <h5 class="fw-bold mb-4" style="color: #0F294A;">Informasi Utama</h5>

                        <ul class="list-unstyled d-flex flex-column gap-3 mb-4">
                            <li class="d-flex align-items-start gap-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width:40px;height:40px;background:#0F294A;color:#D4AF37;">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Gembala Sidang</small>
                                    <strong class="text-dark">{{ $gereja->nama_gembala ?? '-' }}</strong>
                                </div>
                            </li>

                            <li class="d-flex align-items-start gap-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width:40px;height:40px;background:#0F294A;color:#D4AF37;">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Jumlah Jemaat</small>
                                    <strong class="text-dark">{{ number_format($jumlahJemaat) }} Jiwa</strong>
                                </div>
                            </li>

                            @if(!empty($gereja->telepon))
                                <li class="d-flex align-items-start gap-3">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width:40px;height:40px;background:#0F294A;color:#D4AF37;">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Kontak Gereja</small>
                                        <strong class="text-dark">{{ $gereja->telepon }}</strong>
                                    </div>
                                </li>
                            @endif

                            <li class="d-flex align-items-start gap-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width:40px;height:40px;background:#0F294A;color:#D4AF37;">
                                    <i class="fas fa-map-pin"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Alamat</small>
                                    <span class="small text-dark">{{ $gereja->alamat ?? '-' }}</span>
                                </div>
                            </li>
                        </ul>

                        <a href="{{ route('public.gereja.index') }}" class="btn btn-navy w-100">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Gereja
                        </a>
                    </div>
                </div>
            </div>

            <!-- DAFTAR PENGURUS GEREJA LOKAL -->
            <div class="mb-5" data-aos="fade-up">
                <h4 class="fw-bold mb-3" style="color: #0F294A;">
                    <i class="fas fa-users-gear text-warning me-2"></i>Badan Pengurus Jemaat
                </h4>

                @if($pengurus->count() > 0)
                    <div class="row g-3">
                        @foreach($pengurus as $item)
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="card-modern p-3 h-100 d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width:46px;height:46px;background:#0F294A;color:#D4AF37;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <small class="text-warning fw-semibold d-block">{{ $item->jabatan ?? 'Pengurus' }}</small>
                                        <h6 class="fw-bold text-dark mb-0">{{ $item->nama ?? $item->nama_lengkap ?? '-' }}</h6>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-light border rounded-4 text-muted small">
                        Belum ada data pengurus jemaat yang ditambahkan untuk gereja ini.
                    </div>
                @endif
            </div>

            <!-- KEGIATAN TERBARU DI GEREJA INI -->
            <div data-aos="fade-up">
                <h4 class="fw-bold mb-3" style="color: #0F294A;">
                    <i class="fas fa-calendar-check text-warning me-2"></i>Kegiatan & Pelayanan Gereja
                </h4>

                @if($kegiatans->count() > 0)
                    <div class="row g-4">
                        @foreach($kegiatans as $kegiatan)
                            <div class="col-lg-4 col-md-6">
                                <div class="card-modern h-100 d-flex flex-column">
                                    <div class="p-4 d-flex flex-column flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bg-warning text-dark">{{ $kegiatan->kategori ?? 'Kegiatan' }}</span>
                                            <small class="text-muted">
                                                {{ $kegiatan->tanggal_kegiatan ? $kegiatan->tanggal_kegiatan->format('d M Y') : '' }}
                                            </small>
                                        </div>
                                        <h5 class="fw-bold mb-2" style="color: #0F294A;">{{ $kegiatan->judul }}</h5>
                                        <p class="small text-muted mb-3">{{ Str::limit(strip_tags($kegiatan->deskripsi), 100) }}</p>
                                        <div class="mt-auto pt-3 border-top">
                                            <a href="{{ route('public.kegiatan.show', $kegiatan->slug) }}" class="btn btn-sm btn-outline-primary">
                                                Baca Selengkapnya
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-light border rounded-4 text-muted small">
                        Belum ada agenda kegiatan yang dipublikasikan untuk gereja ini.
                    </div>
                @endif
            </div>
        </div>
    </section>

@endsection