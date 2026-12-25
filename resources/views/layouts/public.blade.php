<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $siteSettings = $settings ?? \App\Models\WebsiteSetting::pluck('value', 'key')->toArray();

        $logoFile = $siteSettings['site_logo'] ?? null;
        if ($logoFile && file_exists(public_path($logoFile))) {
            $logoPath = asset($logoFile) . '?v=' . time();
        } elseif ($logoFile && file_exists(public_path('storage/' . $logoFile))) {
            $logoPath = asset('storage/' . $logoFile) . '?v=' . time();
        } else {
            $logoPath = 'https://ui-avatars.com/api/?name=GKII&background=D4AF37&color=0F294A&bold=true&size=128';
        }

        $waClean = preg_replace('/[^0-9]/', '', $siteSettings['kontak_whatsapp'] ?? '');
    @endphp
    <title>@yield('title', $siteSettings['site_title'] ?? 'Sistem Informasi GKII Daerah Baliem Tengah')</title>

    <!-- Favicon Dinamis -->
    <link rel="icon" type="image/png" href="{{ $logoPath }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- AOS (Animate On Scroll) -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/public.css') }}">
    @stack('styles')
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-gkii fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <img src="{{ $logoPath }}" alt="Logo GKII" width="38" height="38" class="rounded-circle bg-white p-1" style="object-fit: cover;">
                <div class="lh-sm">
                    <span class="d-block">GKII</span>
                    <small class="fw-normal text-warning" style="font-size: 0.72rem;">Wamena — Papua Pegunungan</small>
                </div>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
                    aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                    <!-- 1. Beranda -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            Beranda
                        </a>
                    </li>

                    <!-- 2. Tentang (Dropdown ke Halaman Terpisah) -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('public.tentang.*') ? 'active' : '' }}"
                           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Tentang
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('public.tentang.profil') ? 'active' : '' }}"
                                   href="{{ route('public.tentang.profil') }}">
                                    <i class="fas fa-landmark me-2 text-warning"></i>Profil Gereja
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('public.tentang.visi-misi') ? 'active' : '' }}"
                                   href="{{ route('public.tentang.visi-misi') }}">
                                    <i class="fas fa-bullseye me-2 text-warning"></i>Visi dan Misi
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('public.tentang.struktur') ? 'active' : '' }}"
                                   href="{{ route('public.tentang.struktur') }}">
                                    <i class="fas fa-sitemap me-2 text-warning"></i>Struktur Organisasi
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- 3. Sistem Informasi (Dropdown) -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('public.jemaat.*', 'public.kegiatan.*', 'public.pengurus.*', 'public.gereja.*') ? 'active' : '' }}"
                           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Sistem Informasi
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('public.jemaat.*') ? 'active' : '' }}"
                                   href="{{ route('public.jemaat.index') }}">
                                    <i class="fas fa-users me-2 text-warning"></i>Data Jemaat
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('public.kegiatan.*') ? 'active' : '' }}"
                                   href="{{ route('public.kegiatan.index') }}">
                                    <i class="fas fa-calendar-check me-2 text-warning"></i>Data Kegiatan
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('public.pengurus.*') ? 'active' : '' }}"
                                   href="{{ route('public.pengurus.index') }}">
                                    <i class="fas fa-user-tie me-2 text-warning"></i>Data Pengurus
                                </a>
                            </li>
                            <li><hr class="dropdown-divider border-secondary opacity-25"></li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('public.gereja.*') ? 'active' : '' }}"
                                   href="{{ route('public.gereja.index') }}">
                                    <i class="fas fa-place-of-worship me-2 text-warning"></i>15 Gereja GKII Daerah Baliem Tengah
                                </a>
                            </li>
                        </ul>
                    </li>

                   <!-- 4. Kontak -->
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('public.kontak') ? 'active' : '' }}" href="{{ route('public.kontak') }}">
        Kontak
    </a>
</li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main>
        @yield('content')
    </main>

    <!-- KONTAK & FOOTER -->
    <footer id="kontak" class="footer-gkii">
        <div class="container pb-5">
            <div class="row g-4">
                <!-- Kolom 1: Identitas -->
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <img src="{{ $logoPath }}" alt="Logo GKII" width="34" height="34" class="rounded-circle bg-white p-1" style="object-fit: cover;">
                        <h5 class="fw-bold text-white mb-0">GKII Daerah Baliem Tengah</h5>
                    </div>
                    <p class="small text-white-50 lh-lg mb-4">
                        Sistem Informasi Manajemen Pelayanan Jemaat, Kegiatan, dan Pengurus Gereja Kemah Injil Indonesia (GKII) Daerah Baliem Tengah — Wamena.
                    </p>
                    <div class="d-flex gap-2">
                        @if(!empty($waClean))
                            <a href="{{ 'https://wa.me/' . $waClean }}" target="_blank" class="social-circle" title="WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        @endif
                        @if(!empty($siteSettings['sosmed_facebook']))
                            <a href="{{ $siteSettings['sosmed_facebook'] }}" target="_blank" class="social-circle" title="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        @endif
                        @if(!empty($siteSettings['sosmed_instagram']))
                            <a href="{{ $siteSettings['sosmed_instagram'] }}" target="_blank" class="social-circle" title="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                        @endif
                        @if(!empty($siteSettings['kontak_email']))
                            <a href="{{ 'mailto:' . $siteSettings['kontak_email'] }}" class="social-circle" title="Email">
                                <i class="fas fa-envelope"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Kolom 2: Navigasi Cepat -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="footer-title">Sistem Informasi</h6>
                    <a href="{{ route('public.gereja.index') }}" class="footer-link">15 Gereja Baliem Tengah</a>
                    <a href="{{ route('public.jemaat.index') }}" class="footer-link">Direktori Data Jemaat</a>
                    <a href="{{ route('public.kegiatan.index') }}" class="footer-link">Agenda & Kegiatan Gereja</a>
                    <a href="{{ route('public.pengurus.index') }}" class="footer-link">Data Pengurus Gereja</a>
                    <a href="{{ route('public.tentang.struktur') }}" class="footer-link">Struktur Organisasi Daerah</a>
                </div>

                <!-- Kolom 3: Informasi Kontak -->
                <div class="col-lg-4 col-md-6">
                    <h6 class="footer-title">Hubungi Sekretariat</h6>
                    <ul class="list-unstyled small text-white-50 d-flex flex-column gap-3">
                        <li class="d-flex gap-2">
                            <i class="fas fa-location-dot text-warning mt-1"></i>
                            <span>{{ $siteSettings['kontak_alamat'] ?? 'Wamena, Kabupaten Jayawijaya, Papua Pegunungan' }}</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="fab fa-whatsapp text-warning mt-1"></i>
                            <span>+{{ $siteSettings['kontak_whatsapp'] ?? '6281200000000' }}</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="fas fa-envelope text-warning mt-1"></i>
                            <span>{{ $siteSettings['kontak_email'] ?? 'sekretariat@gkiibaliemtengah.or.id' }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Bottom Bar + Ikon Login Admin Tersembunyi di Kanan Bawah -->
        <div style="background: rgba(0, 0, 0, 0.28); border-top: 1px solid rgba(255,255,255,0.08);">
            <div class="container py-3 d-flex justify-content-between align-items-center">
                <p class="small text-white-50 mb-0">
                    {{ $siteSettings['footer_text'] ?? '© 2026 Gereja Kemah Injil Indonesia (GKII) Daerah Baliem Tengah.' }}
                </p>

                <a href="{{ route('login') }}" class="admin-secret-trigger" aria-label="Akses Internal">
                    <i class="fas fa-lock"></i>
                </a>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 750,
            once: true,
            offset: 60
        });
    </script>
    @stack('scripts')
</body>
</html>