@extends('layouts.public')

@section('title', 'Data Jemaat — GKII Daerah Baliem Tengah')

@section('content')
    <div class="page-header-banner">
        <div class="container">
            <span class="badge bg-warning text-dark mb-2">Sistem Informasi Jemaat</span>
            <h1 class="fw-bold mb-2">Direktori Data Jemaat</h1>
            <p class="text-white-50 mb-0">Informasi keanggotaan jemaat berdasarkan gereja asal dengan perlindungan privasi data pribadi.</p>
        </div>
    </div>

    <section class="section-padding">
        <div class="container">
            <!-- Filter & Pencarian -->
            <form action="{{ route('public.jemaat.index') }}" method="GET" class="card-modern p-4 mb-4">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Filter Berdasarkan Gereja</label>
                        <select name="gereja_id" class="form-select">
                            <option value="">-- Semua Gereja GKII Baliem Tengah --</option>
                            @foreach($gerejas as $g)
                                <option value="{{ $g->id }}" {{ request('gereja_id') == $g->id ? 'selected' : '' }}>
                                    {{ $g->nama_gereja }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Cari Nama atau Nomor Induk Jemaat</label>
                        <input type="text" name="search" class="form-control" placeholder="Ketik nama jemaat..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-navy w-100">
                            <i class="fas fa-filter me-1"></i> Tampilkan
                        </button>
                    </div>
                </div>
            </form>

            <!-- Catatan Privasi -->
            <div class="alert alert-light border-start border-4 border-warning small mb-4">
                <i class="fas fa-shield-halved text-warning me-2"></i>
                <strong>Perlindungan Privasi:</strong> Demi keamanan data pribadi jemaat, informasi sensitif (seperti nomor telepon dan tanggal lahir lengkap) dibatasi pada tampilan publik dan hanya dapat diakses oleh petugas gereja berwenang.
            </div>

            <!-- Tabel Data Jemaat -->
            <div class="card-modern">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background-color: #0F294A; color: #FFFFFF;">
                            <tr>
                                <th class="py-3 ps-4">No. Induk</th>
                                <th class="py-3">Nama Lengkap</th>
                                <th class="py-3">L/P</th>
                                <th class="py-3">Status Keluarga</th>
                                <th class="py-3">Gereja Asal</th>
                                <th class="py-3 pe-4">Wilayah / Alamat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jemaats as $jemaat)
                                <tr>
                                    <td class="ps-4 fw-semibold text-primary">{{ $jemaat->nomor_induk }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $jemaat->foto ? asset('storage/' . $jemaat->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($jemaat->nama_lengkap) . '&background=E2E8F0&color=0F294A' }}"
                                                 alt="{{ $jemaat->nama_lengkap }}" class="rounded-circle" width="36" height="36" style="object-fit: cover;">
                                            <span class="fw-semibold">{{ $jemaat->nama_lengkap }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $jemaat->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $jemaat->status_keluarga }}</span></td>
                                    <td>{{ $jemaat->gereja->nama_gereja ?? '-' }}</td>
                                    <td class="pe-4 text-muted small">{{ Str::limit($jemaat->alamat, 45) ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        Belum ada data jemaat publik yang ditampilkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                {{ $jemaats->links() }}
            </div>
        </div>
    </section>
@endsection