@extends('layouts.admin')

@section('title', '15 Data Gereja GKII Baliem Tengah')
@section('page_title', 'Manajemen 15 Gereja GKII Daerah Baliem Tengah')

@section('content')

    <!-- Header & Tombol Tambah -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <span class="badge bg-primary px-3 py-2 rounded-pill">
                Terdaftar: {{ $totalTerdaftar }} / 15 Gereja
            </span>
        </div>
        <a href="{{ route('admin.gereja.create') }}" class="btn btn-navy px-4 py-2">
            <i class="fas fa-plus me-2"></i> Tambah Data Gereja
        </a>
    </div>

    <!-- Form Pencarian -->
    <div class="card-admin p-3 mb-4">
        <form action="{{ route('admin.gereja.index') }}" method="GET" class="row g-2">
            <div class="col-md-9">
                <input type="text" name="search" class="form-control"
                       placeholder="Cari nama gereja, nama gembala sidang, atau alamat..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-navy flex-grow-1">
                    <i class="fas fa-search me-1"></i> Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.gereja.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Data Gereja -->
    <div class="card-admin overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #0F294A; color: #FFFFFF;">
                    <tr>
                        <th class="py-3 ps-4" width="60">No</th>
                        <th class="py-3">Gereja</th>
                        <th class="py-3">Gembala Sidang</th>
                        <th class="py-3">Alamat / Lokasi</th>
                        <th class="py-3 text-center">Jemaat</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3 pe-4 text-end" width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gerejas as $index => $gereja)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $gerejas->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $gereja->foto ? asset('storage/' . $gereja->foto) : 'https://images.unsplash.com/photo-1548625149-fc4a29cf7092?auto=format&fit=crop&w=200&q=80' }}"
                                         alt="{{ $gereja->nama_gereja }}" class="rounded-3 border" width="54" height="42" style="object-fit: cover;">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $gereja->nama_gereja }}</div>
                                        <small class="text-muted">{{ $gereja->kegiatans_count }} Kegiatan • {{ $gereja->pengurus_count }} Pengurus</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $gereja->nama_gembala ?? '-' }}</td>
                            <td class="small text-muted">{{ Str::limit($gereja->alamat, 55) ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border px-2 py-1">
                                    {{ $gereja->total_jemaat }} Jiwa
                                </span>
                            </td>
                            <td class="text-center">
                                @if($gereja->is_active)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border">Nonaktif</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end text-nowrap">
                                <a href="{{ route('public.gereja.show', $gereja->slug) }}" target="_blank"
                                   class="btn btn-sm btn-outline-secondary" title="Lihat di Publik">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.gereja.edit', $gereja->id) }}"
                                   class="btn btn-sm btn-warning text-dark" title="Edit">
                                    <i class="fas fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.gereja.destroy', $gereja->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data {{ $gereja->nama_gereja }}? Semua data jemaat & pengurus terkait gereja ini juga akan terhapus.');">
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
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-place-of-worship fs-2 mb-2 d-block opacity-50"></i>
                                Belum ada data gereja. Silakan klik tombol <strong>Tambah Data Gereja</strong> untuk menginput 15 gereja resmi GKII Daerah Baliem Tengah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $gerejas->links() }}
    </div>

@endsection