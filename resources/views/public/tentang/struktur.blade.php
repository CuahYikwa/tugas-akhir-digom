@extends('layouts.public')

@section('title', 'Struktur Organisasi — GKII Daerah Baliem Tengah')

@section('content')
    <div class="page-header-banner" style="padding-top: 7.5rem;">
        <div class="container">
            <span class="badge bg-warning text-dark mb-2">Badan Pengurus Daerah</span>
            <h1 class="fw-bold mb-2">Struktur Organisasi GKII Daerah Baliem Tengah</h1>
            <p class="text-white-50 mb-0">Susunan Kepemimpinan BPD dan Ketua-Ketua Komisi Pelayanan GKII Daerah Baliem Tengah.</p>
        </div>
    </div>

    <section class="section-padding">
        <div class="container">
            <div class="org-tree" data-aos="fade-up">
                <!-- LEVEL 1: KETUA -->
                <div class="row justify-content-center w-100">
                    @foreach($ketua as $item)
                        <div class="col-lg-4 col-md-6">
                            <div class="org-node node-top">
                                @if($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_pejabat }}" class="org-avatar">
                                @endif
                                <div class="org-role">{{ $item->jabatan }}</div>
                                <h5 class="org-name">{{ $item->nama_pejabat }}</h5>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="org-connector-v"></div>

                <!-- LEVEL 2: WAKIL KETUA -->
                <div class="row justify-content-center w-100">
                    @foreach($wakilKetua as $item)
                        <div class="col-lg-4 col-md-6">
                            <div class="org-node">
                                @if($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_pejabat }}" class="org-avatar">
                                @endif
                                <div class="org-role">{{ $item->jabatan }}</div>
                                <h6 class="org-name">{{ $item->nama_pejabat }}</h6>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="org-connector-v"></div>

                <!-- LEVEL 3: SEKRETARIS & BENDAHARA -->
                <div class="row g-3 justify-content-center w-100 mb-2">
                    @foreach($sekretaris as $item)
                        <div class="col-lg-3 col-md-6">
                            <div class="org-node">
                                @if($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_pejabat }}" class="org-avatar">
                                @endif
                                <div class="org-role">{{ $item->jabatan }}</div>
                                <h6 class="org-name">{{ $item->nama_pejabat }}</h6>
                            </div>
                        </div>
                    @endforeach

                    @foreach($bendahara as $item)
                        <div class="col-lg-3 col-md-6">
                            <div class="org-node">
                                @if($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_pejabat }}" class="org-avatar">
                                @endif
                                <div class="org-role">{{ $item->jabatan }}</div>
                                <h6 class="org-name">{{ $item->nama_pejabat }}</h6>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="org-connector-v"></div>

                <!-- LEVEL 4: KETUA-KETUA KOMISI -->
                <div class="w-100 p-4 rounded-4 mt-1" style="background: var(--bg-light); border: 1px dashed #CBD5E1;">
                    <h6 class="text-center fw-bold text-uppercase mb-4" style="color: #0F294A; letter-spacing: 1px;">
                        <i class="fas fa-users-gear text-warning me-2"></i>Ketua-Ketua Komisi & Lembaga Pelayanan
                    </h6>
                    <div class="row g-3">
                        @foreach($ketuaKomisi as $index => $item)
                            <div class="col-xl-3 col-lg-4 col-md-6">
                                <div class="org-node text-start d-flex align-items-center gap-3">
                                    <span class="badge rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                          style="width:32px;height:32px;background:#0F294A;color:#D4AF37;">
                                        {{ $index + 1 }}
                                    </span>
                                    <div>
                                        <div class="org-role mb-1" style="font-size: 0.72rem;">{{ $item->jabatan }}</div>
                                        <h6 class="org-name" style="font-size: 0.9rem;">{{ $item->nama_pejabat }}</h6>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection