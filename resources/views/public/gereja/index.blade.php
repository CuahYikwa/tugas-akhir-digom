@extends('layouts.public')

@section('title', '15 Gereja GKII Daerah Baliem Tengah')

@section('content')
    <div class="page-header-banner">
        <div class="container">
            <span class="badge bg-warning text-dark mb-2">Direktori Jemaat Lokal</span>
            <h1 class="fw-bold mb-2">15 Gereja GKII Daerah Baliem Tengah</h1>
            <p class="text-white-50 mb-0">Daftar resmi gereja-gereja lokal di bawah naungan Klasis / Daerah Baliem Tengah.</p>
        </div>
    </div>

    <section class="section-padding">
        <div class="container">
            <!-- Pencarian -->
            <form action="{{ route('public.gereja.index') }}" method="GET" class="row g-2 mb-4">
                <div class="col-md-10">
                    <input type="text" name="search" class="form-control form-control-lg rounded-3"
                           placeholder="Cari nama gereja, nama gembala, atau alamat..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-navy btn-lg w-100">
                        <i class="fas fa-search me-1"></i> Cari
                    </button>
                </div>
            </form>

            <div class="row g-4">
                @forelse($gerejas as $gereja)
                    <div class="col-lg-4 col-md-6">
                        <div class="card-modern h-100 d-flex flex-column">
                            <img src="{{ $gereja->foto ? asset('storage/' . $gereja->foto) : 'https://images.unsplash.com/photo-1548625149-fc4a29cf7092?auto=format&fit=crop&w=800&q=80' }}"
                                 alt="{{ $gereja->nama_gereja }}" class="w-100" style="height: 210px; object-fit: cover;">
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <h5 class="fw-bold mb-2" style="color: #0F294A;">{{ $gereja->nama_gereja }}</h5>
                                <p class="small text-muted mb-1">
                                    <i class="fas fa-user-tie text-warning me-2"></i>Gembala: <strong>{{ $gereja->nama_gembala ?? '-' }}</strong>
                                </p>
                                <p class="small text-muted mb-2">
                                    <i class="fas fa-location-dot text-warning me-2"></i>{{ $gereja->alamat ?? '-' }}
                                </p>
                                <p class="small text-secondary mb-3">{{ Str::limit($gereja->informasi_singkat, 110) }}</p>

                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <span class="badge bg-light text-dark border">
                                        <i class="fas fa-users text-primary me-1"></i> {{ $gereja->total_jemaat }} Jemaat
                                    </span>
                                    <a href="{{ route('public.gereja.show', $gereja->slug) }}" class="btn btn-sm btn-navy">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info rounded-4 text-center py-5">
                            Belum ada data gereja yang tersedia atau sesuai kata kunci pencarian.
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $gerejas->links() }}
            </div>
        </div>
    </section>
@endsection