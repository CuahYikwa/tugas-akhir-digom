@extends('layouts.admin')

@section('title', 'Struktur Organisasi Daerah')
@section('page_title', 'Struktur Organisasi GKII Daerah Baliem Tengah')

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <span class="text-muted small">Perubahan di sini otomatis memperbarui bagan hierarki pada Halaman Publik.</span>
        <a href="{{ route('admin.struktur.create') }}" class="btn btn-navy px-4 py-2">
            <i class="fas fa-plus me-2"></i> Tambah Jabatan Struktur
        </a>
    </div>

    <div class="card-admin overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead style="background-color: #0F294A; color: #FFFFFF;">
                    <tr>
                        <th class="py-3 ps-4">Urutan</th>
                        <th class="py-3">Tingkat Hierarki</th>
                        <th class="py-3">Jabatan</th>
                        <th class="py-3">Nama Pejabat</th>
                        <th class="py-3 pe-4 text-end" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($strukturs as $st)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $st->urutan }}</td>
                            <td>
                                @php
                                    $tingkatLabel = match($st->tingkat) {
                                        'ketua'        => 'Level 1: Ketua',
                                        'wakil_ketua'  => 'Level 2: Wakil Ketua',
                                        'sekretaris'   => 'Level 3: Sekretaris',
                                        'bendahara'    => 'Level 3: Bendahara',
                                        'ketua_komisi' => 'Level 4: Ketua Komisi',
                                        default        => $st->tingkat,
                                    };
                                @endphp
                                <span class="badge bg-light text-dark border">{{ $tingkatLabel }}</span>
                            </td>
                            <td class="fw-semibold text-primary">{{ $st->jabatan }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($st->foto)
                                        <img src="{{ asset('storage/' . $st->foto) }}" class="rounded-circle border" width="34" height="34" style="object-fit:cover;">
                                    @endif
                                    <span class="fw-bold text-dark">{{ $st->nama_pejabat }}</span>
                                </div>
                            </td>
                            <td class="pe-4 text-end text-nowrap">
                                <a href="{{ route('admin.struktur.edit', $st->id) }}" class="btn btn-sm btn-warning text-dark"><i class="fas fa-pen-to-square"></i></a>
                                <form action="{{ route('admin.struktur.destroy', $st->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus jabatan {{ $st->jabatan }}?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection