@extends('layouts.public')

@section('title', 'Profil Gereja — GKII Daerah Baliem Tengah')

@section('content')
    <div class="page-header-banner" style="padding-top: 7.5rem;">
        <div class="container">
            <span class="badge bg-warning text-dark mb-2">Tentang Organisasi</span>
            <h1 class="fw-bold mb-2">Profil GKII Daerah Baliem Tengah</h1>
            <p class="text-white-50 mb-0">Sejarah, identitas pelayanan, dan cakupan wilayah Gereja Kemah Injil Indonesia (GKII) Daerah Baliem Tengah.</p>
        </div>
    </div>

    <section class="section-padding">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7" data-aos="fade-right">
                    <span class="section-subtitle">Profil Organisasi</span>
                    <h2 class="section-title">Mengenal GKII Daerah Baliem Tengah</h2>
                    <div class="title-divider"></div>

                    <div class="text-secondary lh-lg" style="white-space: pre-line;">
                        {{ $settings['profil_gereja'] ?? 'Gereja Kemah Injil Indonesia (GKII) Daerah Baliem Tengah merupakan persekutuan 15 jemaat lokal di Kabupaten Jayawijaya, Provinsi Papua Pegunungan.' }}
                    </div>

                    <div class="row g-3 mt-4">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light border-start border-4 border-primary">
                                <h6 class="fw-bold text-dark mb-1"><i class="fas fa-database text-warning me-2"></i>Terintegrasi</h6>
                                <small class="text-muted">Pendataan 15 gereja lokal dalam satu sistem klasis terpusat.</small>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light border-start border-4 border-warning">
                                <h6 class="fw-bold text-dark mb-1"><i class="fas fa-shield-halved text-primary me-2"></i>Transparan & Aman</h6>
                                <small class="text-muted">Informasi pelayanan terbuka dengan proteksi privasi jemaat.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5" data-aos="fade-left">
                    <div class="card-modern p-4 p-md-5" style="background: linear-gradient(145deg, #0F294A, #09192F); color: #fff;">
                        <h4 class="fw-bold text-warning mb-3">
                            <i class="fas fa-bullseye me-2"></i>Tujuan Sistem Informasi
                        </h4>
                        <ul class="list-unstyled d-flex flex-column gap-3 mb-0 text-white-50">
                            <li class="d-flex gap-3">
                                <i class="fas fa-check-circle text-warning mt-1"></i>
                                <span>Menghimpun dan memutakhirkan data keanggotaan jemaat dari 15 gereja lokal di wilayah Baliem Tengah secara akurat.</span>
                            </li>
                            <li class="d-flex gap-3">
                                <i class="fas fa-check-circle text-warning mt-1"></i>
                                <span>Mendokumentasikan seluruh program kerja, ibadah raya, dan kegiatan komisi pelayanan secara terstruktur.</span>
                            </li>
                            <li class="d-flex gap-3">
                                <i class="fas fa-check-circle text-warning mt-1"></i>
                                <span>Menyajikan laporan rekapitulasi pelayanan yang cepat bagi Badan Pengurus Daerah (BPD) GKII Baliem Tengah.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection