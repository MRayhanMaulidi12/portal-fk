@extends('layouts.admin')

@section('title', 'Manajemen Pengguna - Portal Fakultas Kedokteran')
@section('page-title', 'Daftar & Form Pengguna')

@section('header-actions')
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
        <span class="material-symbols-outlined" aria-hidden="true">person_add</span>
        <span>Tambah Pengguna</span>
    </a>
@endsection

@section('admin-content')
    <div class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th class="align-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $item)
                        <tr>
                            <td class="table-title">{{ $item->name }}</td>
                            <td class="table-sub">{{ $item->email }}</td>
                            <td>
                                <span class="badge {{ $item->isAdmin() ? 'badge-gold' : 'badge-green' }}">
                                    {{ $item->isAdmin() ? 'Admin' : 'Editor' }}
                                </span>
                            </td>
                            <td>
                                <div class="cell-actions">
                                    <a href="{{ route('admin.users.edit', $item) }}" class="btn btn-outline btn-sm">Ubah</a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $item) }}" onsubmit="return confirm('Hapus pengguna ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">Belum ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <p class="table-footer-text">
                Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pengguna
            </p>
            {{ $users->links('admin.partials.pagination') }}
        </div>
    </div>
@endsection
