<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') — GKII Daerah Baliem Tengah</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Font Awesome 6 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Custom Admin CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    @stack('styles')
</head>
<body>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- SIDEBAR -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <i class="fas fa-church"></i>
            </div>
            <div class="lh-sm">
                <span class="fw-bold d-block text-white" style="font-size: 0.95rem;">GKII BALIEM TENGAH</span>
                <small class="text-warning" style="font-size: 0.72rem;">Panel Administrasi</small>
            </div>
        </div>

        <div class="sidebar-heading">Menu Utama</div>
        <ul class="sidebar-menu">
            <!-- 1. Dashboard -->
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- 2. 15 Data Gereja GKII Baliem Tengah (Khusus Admin Klasis) -->
            @if(Auth::user()->isAdminKlasis())
                <li>
                    <a href="{{ Route::has('admin.gereja.index') ? route('admin.gereja.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('admin.gereja.*') ? 'active' : '' }}">
                        <i class="fas fa-place-of-worship"></i>
                        <span>15 Data Gereja GKII</span>
                    </a>
                </li>
            @endif

            <!-- 3. Data Jemaat -->
            <li>
                <a href="{{ Route::has('admin.jemaat.index') ? route('admin.jemaat.index') : '#' }}"
                   class="nav-link {{ request()->routeIs('admin.jemaat.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    <span>Data Jemaat</span>
                </a>
            </li>

            <!-- 4. Data Kegiatan -->
            <li>
                <a href="{{ Route::has('admin.kegiatan.index') ? route('admin.kegiatan.index') : '#' }}"
                   class="nav-link {{ request()->routeIs('admin.kegiatan.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-check"></i>
                    <span>Data Kegiatan</span>
                </a>
            </li>

            <!-- 5. Data Pengurus -->
            <li>
                <a href="{{ Route::has('admin.pengurus.index') ? route('admin.pengurus.index') : '#' }}"
                   class="nav-link {{ request()->routeIs('admin.pengurus.*') ? 'active' : '' }}">
                    <i class="fas fa-user-tie"></i>
                    <span>Data Pengurus</span>
                </a>
            </li>
        </ul>

        @if(Auth::user()->isAdminKlasis())
            <div class="sidebar-heading">Manajemen Daerah / Klasis</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ Route::has('admin.struktur.index') ? route('admin.struktur.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('admin.struktur.*') ? 'active' : '' }}">
                        <i class="fas fa-sitemap"></i>
                        <span>Struktur Organisasi</span>
                    </a>
                </li>
                <li>
                    <a href="{{ Route::has('admin.users.index') ? route('admin.users.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="fas fa-user-shield"></i>
                        <span>Akun Admin Gereja</span>
                    </a>
                </li>
                <li>
                    <a href="{{ Route::has('admin.settings.index') ? route('admin.settings.index') : '#' }}"
                       class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <i class="fas fa-sliders"></i>
                        <span>Pengaturan Website</span>
                    </a>
                </li>
            </ul>
        @endif

        <div class="sidebar-heading">Pelaporan</div>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ Route::has('admin.laporan.index') ? route('admin.laporan.index') : '#' }}"
                   class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                    <i class="fas fa-file-lines"></i>
                    <span>Laporan & Statistik</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- MAIN WRAPPER -->
    <div class="admin-main">
        <!-- TOPBAR -->
        <header class="admin-topbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none" id="sidebarToggle" type="button">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <h6 class="fw-bold mb-0 text-dark">@yield('page_title', 'Dashboard')</h6>
                    <small class="text-muted d-none d-sm-inline">
                        @if(Auth::user()->isAdminKlasis())
                            Hak Akses: <span class="badge bg-primary">Admin Klasis / Daerah</span>
                        @else
                            Hak Akses: <span class="badge bg-success">Admin {{ Auth::user()->gereja->nama_gereja ?? 'Gereja' }}</span>
                        @endif
                    </small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 gap-md-3">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-3">
                    <i class="fas fa-globe me-1"></i> <span class="d-none d-md-inline">Lihat Website</span>
                </a>

                <div class="dropdown">
                    <button class="btn btn-sm btn-light border dropdown-toggle d-flex align-items-center gap-2 rounded-3 px-3 py-2"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle text-primary fs-6"></i>
                        <span class="fw-semibold small d-none d-md-inline">{{ Auth::user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold small">{{ Auth::user()->name }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ Auth::user()->email }}</div>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger small py-2">
                                    <i class="fas fa-right-from-bracket me-2"></i> Keluar (Logout)
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- KONTEN HALAMAN -->
        <main class="admin-content">
            <!-- Notifikasi Global -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                    <div class="fw-bold mb-1"><i class="fas fa-circle-exclamation me-1"></i> Terdapat kesalahan pengisian formulir:</div>
                    <ul class="mb-0 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- FOOTER ADMIN -->
        <footer class="bg-white border-top py-3 px-4 text-center text-md-start d-flex flex-wrap justify-content-between small text-muted">
            <span>Sistem Informasi Gereja Kemah Injil Indonesia (GKII) Daerah Baliem Tengah</span>
            <span>Wamena — Papua Pegunungan</span>
        </footer>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

    <script>
        // Toggle Sidebar Mobile
        const sidebar = document.getElementById('adminSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const toggleBtn = document.getElementById('sidebarToggle');

        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('show');
                backdrop.classList.toggle('show');
            });
        }

        if (backdrop) {
            backdrop.addEventListener('click', () => {
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
            });
        }

        // Helper Global: Preview Gambar Sebelum Upload
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            if (input.files && input.files[0] && preview) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    @stack('scripts')
</body>
</html>