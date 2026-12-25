<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Gereja;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::with('gereja')->orderBy('role')->orderBy('name')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $gerejas = Gereja::orderBy('nama_gereja')->get();
        return view('admin.users.create', compact('gerejas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:150'],
            'email'     => ['required', 'email', 'max:150', 'unique:users,email'],
            'password'  => ['required', 'string', 'min:8', 'confirmed'],
            'role'      => ['required', 'in:admin_klasis,admin_gereja'],
            'gereja_id' => ['required_if:role,admin_gereja', 'nullable', 'exists:gerejas,id'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'gereja_id.required_if' => 'Gereja wajib dipilih untuk akun Admin Gereja.',
            'password.confirmed'    => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        if ($validated['role'] === 'admin_klasis') {
            $validated['gereja_id'] = null;
        }

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->boolean('is_active');

        $user = User::create($validated);

        ActivityLog::record('CREATE', 'Manajemen Akun', "Membuat akun {$user->role}: {$user->name} ({$user->email})");

        return redirect()->route('admin.users.index')
            ->with('success', "Akun {$user->name} berhasil dibuat.");
    }

    public function edit(User $user)
    {
        $gerejas = Gereja::orderBy('nama_gereja')->get();
        return view('admin.users.edit', compact('user', 'gerejas'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:150'],
            'email'     => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'password'  => ['nullable', 'string', 'min:8', 'confirmed'],
            'role'      => ['required', 'in:admin_klasis,admin_gereja'],
            'gereja_id' => ['required_if:role,admin_gereja', 'nullable', 'exists:gerejas,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($validated['role'] === 'admin_klasis') {
            $validated['gereja_id'] = null;
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Cegah Admin Klasis menonaktifkan dirinya sendiri
        if ($user->id === Auth::id()) {
            $validated['is_active'] = true;
            $validated['role'] = 'admin_klasis';
        } else {
            $validated['is_active'] = $request->boolean('is_active');
        }

        $user->update($validated);

        ActivityLog::record('UPDATE', 'Manajemen Akun', "Memperbarui akun: {$user->name} ({$user->email})");

        return redirect()->route('admin.users.index')
            ->with('success', "Akun {$user->name} berhasil diperbarui.");
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');
        }

        $nama = $user->name;
        $user->delete();

        ActivityLog::record('DELETE', 'Manajemen Akun', "Menghapus akun pengguna: {$nama}");

        return redirect()->route('admin.users.index')
            ->with('success', "Akun {$nama} berhasil dihapus.");
    }
}