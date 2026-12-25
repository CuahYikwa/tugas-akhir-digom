@extends('layouts.admin')

@section('title', 'Akun Admin Gereja')
@section('page_title', 'Manajemen Akun Administrator')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <span class="text-muted small">Kelola akun login untuk Admin Klasis dan Operator 15 Gereja Lokal.</span>
        <a href="{{ route('admin.users.create') }}" class="btn btn-navy px-4 py-2">
            <i class="fas fa-user-plus me-2"></i> Buat Akun Admin
        </a>
    </div>

    <div class="card-admin overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead style="background-color: #0F294A; color: #FFFFFF;">
                    <tr>
                        <th class="py-3 ps-4">Nama Pengguna</th>
                        <th class="py-3">Email Login</th>
                        <th class="py-3">Role / Hak Akses</th>
                        <th class="py-3">Gereja Dikelola</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3 pe-4 text-end" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        <tr>
                            <td class="ps-4 fw-bold text-dark">{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>
                                @if($u->role === 'admin_klasis')
                                    <span class="badge bg-primary">Admin Klasis / Daerah</span>
                                @else
                                    <span class="badge bg-info text-dark">Admin Gereja</span>
                                @endif
                            </td>
                            <td>{{ $u->gereja->nama_gereja ?? 'Seluruh Daerah (15 Gereja)' }}</td>
                            <td class="text-center">
                                @if($u->is_active)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border">Nonaktif</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end text-nowrap">
                                <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-sm btn-warning text-dark"><i class="fas fa-pen-to-square"></i></a>
                                @if($u->id !== Auth::id())
                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus akun {{ $u->name }}?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
@endsection