@extends('layouts.admin')

@section('title', 'Buat Akun Admin')
@section('page_title', 'Buat Akun Admin Gereja / Klasis')

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary rounded-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card-admin p-4 p-md-5">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Lengkap Admin <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email Login <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Peran (Role) <span class="text-danger">*</span></label>
                    <select name="role" id="roleSelect" class="form-select" required>
                        <option value="admin_gereja" {{ old('role') === 'admin_gereja' ? 'selected' : '' }}>Admin Gereja (Operator Lokal)</option>
                        <option value="admin_klasis" {{ old('role') === 'admin_klasis' ? 'selected' : '' }}>Admin Klasis / Daerah</option>
                    </select>
                </div>

                <div class="col-md-6" id="gerejaSelectWrapper">
                    <label class="form-label fw-semibold">Gereja yang Dikelola <span class="text-danger">*</span></label>
                    <select name="gereja_id" class="form-select">
                        <option value="">-- Pilih Gereja Lokal --</option>
                        @foreach($gerejas as $g)
                            <option value="{{ $g->id }}" {{ old('gereja_id') == $g->id ? 'selected' : '' }}>{{ $g->nama_gereja }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kata Sandi (Min. 8 Karakter) <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>

                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                        <label class="form-check-label fw-semibold" for="is_active">Akun Aktif (Dapat Login)</label>
                    </div>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.users.index') }}" class="btn btn-light border px-4">Batal</a>
                <button type="submit" class="btn btn-navy px-4"><i class="fas fa-save me-2"></i> Simpan Akun</button>
            </div>
        </form>
    </div>
@endsection