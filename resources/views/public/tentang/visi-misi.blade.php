@extends('layouts.public')

@section('title', 'Visi dan Misi — GKII Daerah Baliem Tengah')

@section('content')
    <div class="page-header-banner" style="padding-top: 7.5rem;">
        <div class="container">
            <span class="badge bg-warning text-dark mb-2">Arah Pelayanan</span>
            <h1 class="fw-bold mb-2">Visi dan Misi Organisasi</h1>
            <p class="text-white-50 mb-0">Landasan panggilan pelayanan dan tujuan strategis GKII Daerah Baliem Tengah.</p>
        </div>
    </div>

    <section class="section-padding" style="background-color: var(--bg-light);">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5" data-aos="fade-up">
                    <div class="card-modern p-4 p-md-5 h-100 border-top border-4 border-warning">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3"
                             style="width:54px;height:54px;background:#0F294A;color:#D4AF37;font-size:1.4rem;">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3 class="fw-bold mb-3" style="color: #0F294A;">Visi</h3>
                        <p class="text-secondary lh-lg mb-0" style="white-space: pre-line;">
                            {{ $settings['visi'] ?? '' }}
                        </p>
                    </div>
                </div>

                <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-modern p-4 p-md-5 h-100 border-top border-4 border-primary">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3"
                             style="width:54px;height:54px;background:#0F294A;color:#D4AF37;font-size:1.4rem;">
                            <i class="fas fa-list-check"></i>
                        </div>
                        <h3 class="fw-bold mb-3" style="color: #0F294A;">Misi</h3>
                        <div class="text-secondary lh-lg mb-0" style="white-space: pre-line;">
                            {{ $settings['misi'] ?? '' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection