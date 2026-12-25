@extends('layouts.public')

@section('title', $settings['site_title'] ?? 'Beranda — GKII Daerah Baliem Tengah')

@section('content')

    @php
        $siteSettings = $settings ?? \App\Models\WebsiteSetting::pluck('value', 'key')->toArray();

        $heroBgFile = $siteSettings['hero_bg_image'] ?? null;
        if ($heroBgFile && file_exists(public_path($heroBgFile))) {
            $heroBgUrl = asset($heroBgFile) . '?v=' . time();
        } elseif ($heroBgFile && file_exists(public_path('storage/' . $heroBgFile))) {
            $heroBgUrl = asset('storage/' . $heroBgFile) . '?v=' . time();
        } else {
            $heroBgUrl = 'https://images.unsplash.com/photo-1438232992991-995b7058bbb3?auto=format&fit=crop&w=1600&q=80';
        }
    @endphp

    <!-- HERO SECTION BERANDA TUNGGAL -->
    <section class="hero-section min-vh-100 d-flex align-items-center" style="background-image: url('{{ $heroBgUrl }}');">
        <div class="hero-overlay"></div>
        <div class="container hero-content py-5">
            <div class="row align-items-center">
                <div class="col-lg-9" data-aos="fade-up">
                    <span class="hero-badge">
                        <i class="fas fa-cross me-2"></i>Sistem Informasi Terpadu Pelayanan
                    </span>

                    <h1 class="hero-title">
                        {{ $siteSettings['hero_title'] ?? 'SELAMAT DATANG DI WEBSITE GKII WAMENA' }}
                    </h1>

                    <p class="lead text-white-50 mb-4" style="max-width: 760px;">
                        {{ $siteSettings['hero_description'] ?? 'Kami mempersembahkan sebuah platform inovatif untuk memudahkan pengelolaan data jemaat, kegiatan, dan pengurus gereja. Aplikasi ini dirancang untuk memberikan kemudahan dan efisiensi dalam mengelola segala informasi terkait GKII Daerah Baliem Tengah.' }}
                    </p>

                    <div class="hero-feature-box mb-4" style="max-width: 780px;">
                        {{ $siteSettings['hero_paragraph_2'] ?? 'Pengelolaan Data Jemaat: Simpan dan akses informasi jemaat dengan mudah dan cepat. Manajemen Kegiatan: Atur dan pantau kegiatan gereja dari satu tempat. Dapatkan informasi mengenai pengurus gereja.' }}
                    </div>

                    <div class="d-flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('public.tentang.profil') }}" class="btn btn-gold">
                            <i class="fas fa-compass me-2"></i>Tentang GKII
                        </a>
                        <a href="{{ route('public.gereja.index') }}" class="btn btn-outline-light-custom">
                            <i class="fas fa-church me-2"></i>Lihat Data Gereja
                        </a>
                    </div>
                </div>
            </div>

            <!-- Statistik Ringkas -->
            <div class="row g-3 mt-5 pt-3" data-aos="fade-up" data-aos-delay="150">
                <div class="col-md-4">
                    <a href="{{ route('public.gereja.index') }}" class="text-decoration-none">
                        <div class="p-3 rounded-4 d-flex align-items-center gap-3"
                             style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12);">
                            <div class="rounded-3 d-flex align-items-center justify-content-center"
                                 style="width:52px;height:52px;background:rgba(212,175,55,0.2);color:#D4AF37;font-size:1.4rem;">
                                <i class="fas fa-place-of-worship"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-0 text-white">{{ $totalGereja }} / 15</h3>
                                <small class="text-white-50">Gereja Lokal Terdaftar</small>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('public.jemaat.index') }}" class="text-decoration-none">
                        <div class="p-3 rounded-4 d-flex align-items-center gap-3"
                             style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12);">
                            <div class="rounded-3 d-flex align-items-center justify-content-center"
                                 style="width:52px;height:52px;background:rgba(212,175,55,0.2);color:#D4AF37;font-size:1.4rem;">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-0 text-white">{{ number_format($totalJemaat) }}</h3>
                                <small class="text-white-50">Total Jiwa / Jemaat</small>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('public.kegiatan.index') }}" class="text-decoration-none">
                        <div class="p-3 rounded-4 d-flex align-items-center gap-3"
                             style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12);">
                            <div class="rounded-3 d-flex align-items-center justify-content-center"
                                 style="width:52px;height:52px;background:rgba(212,175,55,0.2);color:#D4AF37;font-size:1.4rem;">
                                <i class="fas fa-calendar-days"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-0 text-white">{{ number_format($totalKegiatan) }}</h3>
                                <small class="text-white-50">Agenda & Kegiatan Pelayanan</small>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection