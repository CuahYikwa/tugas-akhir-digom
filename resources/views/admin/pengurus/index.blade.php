@extends('layouts.admin')

@section('title', 'Data Pengurus Gereja')
@section('page_title', 'Manajemen Pengurus Gereja Lokal')

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <span class="text-muted small">Total Pengurus Terdaftar: <strong>{{ $penguruses->total() }}</strong> Orang</span>
        <a href="{{ route('admin.pengurus.create') }}" class="btn btn-navy px-4 py-2">
            <i class="fas fa-user-plus me-2"></i> Tambah Pengurus
        </a>
    </div>

    <div class="card-admin p-3 mb-4">
        <form action="{{ route('admin.pengurus.index') }}" method="GET" class="row g-2">
            @if($isKlasis)
                <div class="col-md-4">
                    <select name="gereja_id" class="form-select">
                        <option value="">-- Semua Gereja --</option>
                        @foreach($gerejas as $g)
                            <option value="{{ $g->id }}" {{ request('gereja_id') == $g->id ? 'selected' : '' }}>{{ $g->nama_gereja }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="{{ $isKlasis ? 'col-md-5' : 'col-md-9' }}">
                <input type="text" name="search" class="form-control" placeholder="Cari nama pengurus, jabatan, atau periode..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-navy flex-grow-1"><i class="fas fa-search me-1"></i> Cari</button>
                @if(request()->hasAny(['gereja_id', 'search']))
                    <a href="{{ route('admin.pengurus.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-admin overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead style="background-color: #0F294A; color: #FFFFFF;">
                    <tr>
                        <th class="py-3 ps-4">Urutan</th>
                        <th class="py-3">Nama Pengurus</th>
                        <th class="py-3">Jabatan</th>
                        <th class="py-3">Gereja</th>
                        <th class="py-3">Periode</th>
                        <th class="py-3 pe-4 text-end" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penguruses as $p)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $p->urutan }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $p->foto ? asset('storage/' . $p->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($p->nama_pengurus) . '&background=0F294A&color=D4AF37' }}"
                                         alt="{{ $p->nama_pengurus }}" class="rounded-circle border" width="40" height="40" style="object-fit: cover;">
                                    <span class="fw-bold text-dark">{{ $p->nama_pengurus }}</span>
                                </div>
                            </td>
                            <td><span class="badge bg-warning text-dark">{{ $p->jabatan }}</span></td>
                            <td>{{ $p->gereja->nama_gereja ?? '-' }}</td>
                            <td>{{ $p->periode }}</td>
                            <td class="pe-4 text-end text-nowrap">
                                <a href="{{ route('admin.pengurus.edit', $p->id) }}" class="btn btn-sm btn-warning text-dark"><i class="fas fa-pen-to-square"></i></a>
                                <form action="{{ route('admin.pengurus.destroy', $p->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus pengurus {{ $p->nama_pengurus }}?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada data pengurus gereja.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $penguruses->links() }}</div>
@endsection