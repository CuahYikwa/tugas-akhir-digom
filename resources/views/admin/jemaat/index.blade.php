@extends('layouts.admin')

@section('title', 'Data Jemaat')
@section('page_title', 'Manajemen Data Jemaat')

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <span class="text-muted small">Total Data Ditampilkan: <strong>{{ $jemaats->total() }}</strong> Jiwa</span>
        </div>
        <a href="{{ route('admin.jemaat.create') }}" class="btn btn-navy px-4 py-2">
            <i class="fas fa-user-plus me-2"></i> Tambah Data Jemaat
        </a>
    </div>

    <!-- Filter & Pencarian -->
    <div class="card-admin p-3 mb-4">
        <form action="{{ route('admin.jemaat.index') }}" method="GET" class="row g-2">
            @if($isKlasis)
                <div class="col-md-4">
                    <select name="gereja_id" class="form-select">
                        <option value="">-- Semua Gereja (15 Gereja) --</option>
                        @foreach($gerejas as $g)
                            <option value="{{ $g->id }}" {{ request('gereja_id') == $g->id ? 'selected' : '' }}>
                                {{ $g->nama_gereja }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="col-md-3">
                <select name="status_keluarga" class="form-select">
                    <option value="">-- Semua Status Keluarga --</option>
                    @foreach(['Kepala Keluarga', 'Istri', 'Anak', 'Lainnya'] as $st)
                        <option value="{{ $st }}" {{ request('status_keluarga') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div class="{{ $isKlasis ? 'col-md-3' : 'col-md-6' }}">
                <input type="text" name="search" class="form-control"
                       placeholder="Cari nama, nomor induk, atau no. HP..." value="{{ request('search') }}">
            </div>

            <div class="{{ $isKlasis ? 'col-md-2' : 'col-md-3' }} d-flex gap-2">
                <button type="submit" class="btn btn-navy flex-grow-1">
                    <i class="fas fa-search me-1"></i> Filter
                </button>
                @if(request()->hasAny(['gereja_id', 'status_keluarga', 'search']))
                    <a href="{{ route('admin.jemaat.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Biodata Lengkap Jemaat (Hanya Terlihat Admin) -->
    <div class="card-admin overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead style="background-color: #0F294A; color: #FFFFFF;">
                    <tr>
                        <th class="py-3 ps-4">No. Induk</th>
                        <th class="py-3">Nama Lengkap</th>
                        <th class="py-3">L/P</th>
                        <th class="py-3">TTL</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">No. Telepon</th>
                        <th class="py-3">Gereja Asal</th>
                        <th class="py-3 text-center">Publik</th>
                        <th class="py-3 pe-4 text-end" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jemaats as $jemaat)
                        <tr>
                            <td class="ps-4 fw-bold text-primary">{{ $jemaat->nomor_induk }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $jemaat->foto ? asset('storage/' . $jemaat->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($jemaat->nama_lengkap) . '&background=E2E8F0&color=0F294A' }}"
                                         alt="{{ $jemaat->nama_lengkap }}" class="rounded-circle border" width="36" height="36" style="object-fit: cover;">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $jemaat->nama_lengkap }}</div>
                                        <small class="text-muted">{{ Str::limit($jemaat->alamat, 35) }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $jemaat->jenis_kelamin }}</td>
                            <td>
                                {{ $jemaat->tempat_lahir ?? '-' }}{{ $jemaat->tanggal_lahir ? ', ' . $jemaat->tanggal_lahir->format('d/m/Y') : '' }}
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $jemaat->status_keluarga }}</span></td>
                            <td>{{ $jemaat->no_telepon ?? '-' }}</td>
                            <td class="fw-semibold">{{ $jemaat->gereja->nama_gereja ?? '-' }}</td>
                            <td class="text-center">
                                @if($jemaat->tampilkan_publik)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle" title="Tampil di halaman publik">Ya</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border" title="Disembunyikan dari publik">Privat</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end text-nowrap">
                                <a href="{{ route('admin.jemaat.edit', $jemaat->id) }}" class="btn btn-sm btn-warning text-dark" title="Edit">
                                    <i class="fas fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.jemaat.destroy', $jemaat->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus data jemaat {{ $jemaat->nama_lengkap }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                Belum ada data jemaat yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $jemaats->links() }}</div>

@endsection