@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Ringkasan & Statistik Pelayanan')

@section('content')

    <!-- 1. KARTU STATISTIK REAL-TIME -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">
                        {{ $isKlasis ? 'Total Gereja Lokal' : 'Gereja Terdaftar' }}
                    </span>
                    <h3 class="fw-bold mb-0" style="color: #0F294A;">
                        {{ $totalGereja }} @if($isKlasis)<small class="fs-6 text-muted">/ 15</small>@endif
                    </h3>
                </div>
                <div class="stat-icon" style="background: rgba(15, 41, 74, 0.1); color: #0F294A;">
                    <i class="fas fa-place-of-worship"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Total Data Jemaat</span>
                    <h3 class="fw-bold mb-0" style="color: #0F294A;">{{ number_format($totalJemaat) }}</h3>
                </div>
                <div class="stat-icon" style="background: rgba(212, 175, 55, 0.18); color: #B89426;">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Total Agenda Kegiatan</span>
                    <h3 class="fw-bold mb-0" style="color: #0F294A;">{{ number_format($totalKegiatan) }}</h3>
                </div>
                <div class="stat-icon" style="background: rgba(25, 135, 84, 0.12); color: #198754;">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Total Pengurus Gereja</span>
                    <h3 class="fw-bold mb-0" style="color: #0F294A;">{{ number_format($totalPengurus) }}</h3>
                </div>
                <div class="stat-icon" style="background: rgba(13, 110, 253, 0.12); color: #0D6EFD;">
                    <i class="fas fa-user-tie"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. GRAFIK STATISTIK (CHART.JS) -->
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card-admin p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-0" style="color: #0F294A;">Statistik Jumlah Jemaat per Gereja</h6>
                        <small class="text-muted">Data aktual dari database sistem</small>
                    </div>
                    <span class="badge bg-light text-dark border">Grafik Batang</span>
                </div>
                <div style="height: 300px;">
                    <canvas id="jemaatChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-admin p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-0" style="color: #0F294A;">Perkembangan Kegiatan</h6>
                        <small class="text-muted">6 bulan terakhir</small>
                    </div>
                    <span class="badge bg-light text-dark border">Tren Bulanan</span>
                </div>
                <div style="height: 300px;">
                    <canvas id="kegiatanChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. AKTIVITAS TERBARU (AUDIT LOG) -->
    <div class="card-admin p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h6 class="fw-bold mb-0" style="color: #0F294A;">
                    <i class="fas fa-clock-rotate-left text-warning me-2"></i>Aktivitas Sistem Terbaru
                </h6>
                <small class="text-muted">Catatan riwayat login dan perubahan data oleh administrator</small>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Aksi</th>
                        <th>Modul</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentLogs as $log)
                        <tr>
                            <td class="text-muted text-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                            <td class="fw-semibold">{{ $log->user->name ?? 'Sistem' }}</td>
                            <td>
                                @php
                                    $badgeClass = match($log->aksi) {
                                        'CREATE' => 'bg-success',
                                        'UPDATE' => 'bg-warning text-dark',
                                        'DELETE' => 'bg-danger',
                                        'LOGIN'  => 'bg-primary',
                                        default  => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $log->aksi }}</span>
                            </td>
                            <td><span class="fw-semibold text-dark">{{ $log->modul }}</span></td>
                            <td class="text-secondary">{{ $log->keterangan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada catatan aktivitas sistem.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    // 1. Bar Chart: Jumlah Jemaat per Gereja
    const ctxJemaat = document.getElementById('jemaatChart').getContext('2d');
    const gerejaLabels = @json($chartGerejaLabels);
    const gerejaData = @json($chartGerejaData);

    new Chart(ctxJemaat, {
        type: 'bar',
        data: {
            labels: gerejaLabels.length ? gerejaLabels : ['Belum ada data gereja'],
            datasets: [{
                label: 'Jumlah Jemaat (Jiwa)',
                data: gerejaData.length ? gerejaData : [0],
                backgroundColor: 'rgba(15, 41, 74, 0.85)',
                borderColor: '#D4AF37',
                borderWidth: 1.5,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });

    // 2. Line Chart: Perkembangan Kegiatan 6 Bulan Terakhir
    const ctxKegiatan = document.getElementById('kegiatanChart').getContext('2d');
    new Chart(ctxKegiatan, {
        type: 'line',
        data: {
            labels: @json($chartBulanLabels),
            datasets: [{
                label: 'Jumlah Kegiatan',
                data: @json($chartKegiatanData),
                borderColor: '#D4AF37',
                backgroundColor: 'rgba(212, 175, 55, 0.18)',
                borderWidth: 3,
                pointBackgroundColor: '#0F294A',
                pointRadius: 5,
                fill: true,
                tension: 0.35
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
</script>
@endpush