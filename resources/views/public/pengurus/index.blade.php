@extends('layouts.public')

@section('title', 'Data Pengurus — GKII Daerah Baliem Tengah')

@section('content')
    <div class="page-header-banner">
        <div class="container">
            <span class="badge bg-warning text-dark mb-2">Kepengurusan Gereja</span>
            <h1 class="fw-bold mb-2">Data Pengurus Gereja Lokal</h1>
            <p class="text-white-50 mb-0">Daftar majelis dan pengurus pelayanan di lingkungan GKII Daerah Baliem Tengah.</p>
        </div>
    </div>

    <section class="section-padding">
        <div class="container">
            <form action="{{ route('public.pengurus.index') }}" method="GET" class="card-modern p-4 mb-4">
                <div class="row g-3">
                    <div class="col-md-5">
                        <select name="gereja_id" class="form-select">
                            <option value="">-- Semua Gereja --</option>
                            @foreach($gerejas as $g)
                                <option value="{{ $g->id }}" {{ request('gereja_id') == $g->id ? 'selected' : '' }}>
                                    {{ $g->nama_gereja }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control" placeholder="Cari nama pengurus atau jabatan..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-navy w-100"><i class="fas fa-filter me-1"></i> Filter</button>
                    </div>
                </div>
            </form>

            <div class="row g-4">
                @forelse($penguruses as $p)
                    <div class="col-lg-3 col-md-6">
                        <div class="card-modern text-center p-4 h-100">
                            <img src="{{ $p->foto ? asset('storage/' . $p->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($p->nama_pengurus) . '&background=0F294A&color=D4AF37&size=150' }}"
                                 alt="{{ $p->nama_pengurus }}" class="rounded-circle mx-auto mb-3 border border-3 border-warning"
                                 width="96" height="96" style="object-fit: cover;">
                            <span class="badge bg-warning text-dark mb-2">{{ $p->jabatan }}</span>
                            <h6 class="fw-bold mb-1" style="color: #0F294A;">{{ $p->nama_pengurus }}</h6>
                            <p class="small text-primary fw-semibold mb-1">{{ $p->gereja->nama_gereja ?? '-' }}</p>
                            <small class="text-muted">Periode: {{ $p->periode }}</small>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center py-5 rounded-4">Belum ada data pengurus gereja yang diinput.</div>
                    </div>
                @endforelse
            </div>

            <div class="mt-4">{{ $penguruses->links() }}</div>
        </div>
    </section>
@endsection