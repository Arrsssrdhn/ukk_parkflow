@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-title mb-0">Administrasi</div>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg me-1"></i> Tambah Data
    </button>
</div>

<!-- Tabs -->
<ul class="nav nav-pills mb-3" style="gap:4px;">
    <li class="nav-item">
        <a class="nav-link {{ request('tab','users') == 'users' ? 'active' : '' }}" href="/admin?tab=users" style="font-size:13px;padding:6px 16px;">Users</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('tab') == 'kendaraan' ? 'active' : '' }}" href="/admin?tab=kendaraan" style="font-size:13px;padding:6px 16px;">Kendaraan</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('tab') == 'tarif' ? 'active' : '' }}" href="/admin?tab=tarif" style="font-size:13px;padding:6px 16px;">Tarif</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('tab') == 'area' ? 'active' : '' }}" href="/admin?tab=area" style="font-size:13px;padding:6px 16px;">Area Parkir</a>
    </li>
</ul>

<div class="card-box">
    @if(session('success'))
    <div class="alert alert-success mx-3 mt-3 py-2 px-3" style="font-size:13px;border-radius:8px;">{{ session('success') }}</div>
    @endif
    <table class="table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $d)
            <tr>
                <td style="font-weight:500;">{{ $d->name }}</td>
                <td>{{ $d->email }}</td>
                <td>
                    @if(($d->role ?? 'petugas') == 'admin')
                        <span class="badge-admin">Admin</span>
                    @else
                        <span class="badge-operator">Operator</span>
                    @endif
                </td>
                <td class="text-end">
                    <form method="POST" action="/admin/hapus/{{ $d->id }}" style="display:inline;"
                          onsubmit="return confirm('Hapus user {{ $d->name }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-size:15px;">Tambah User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/admin/tambah">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" style="font-size:13px;">Nama</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-size:13px;">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-size:13px;">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-size:13px;">Role</label>
                        <select name="role" class="form-select">
                            <option value="petugas">Operator</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
