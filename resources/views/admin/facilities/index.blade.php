@extends('layouts.admin')

@section('title', 'Daftar Fasilitas - Portal Fakultas Kedokteran')
@section('page-title', 'Daftar Fasilitas')

@section('header-actions')
    <a href="{{ route('admin.facilities.create') }}" class="btn btn-primary btn-sm">
        <span class="material-symbols-outlined" aria-hidden="true">add</span>
        <span>Tambah Fasilitas</span>
    </a>
@endsection

@section('admin-content')
    <div class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Fasilitas</th>
                        <th>Deskripsi</th>
                        <th class="align-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($facilities as $item)
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:12px;">
                                    @if ($item->imageUrl())
                                        <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}" class="image-preview" style="width:64px; height:48px;">
                                    @endif
                                    <span class="table-title">{{ $item->name }}</span>
                                </div>
                            </td>
                            <td class="table-sub">{{ \Illuminate\Support\Str::limit($item->description, 90) }}</td>
                            <td>
                                <div class="cell-actions">
                                    <a href="{{ route('admin.facilities.edit', $item) }}" class="btn btn-outline btn-sm">Ubah</a>
                                    <form method="POST" action="{{ route('admin.facilities.destroy', $item) }}" onsubmit="return confirm('Hapus fasilitas ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-state">Belum ada data fasilitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <p class="table-footer-text">
                Menampilkan {{ $facilities->firstItem() ?? 0 }}–{{ $facilities->lastItem() ?? 0 }} dari {{ $facilities->total() }} fasilitas
            </p>
            {{ $facilities->links('admin.partials.pagination') }}
        </div>
    </div>
@endsection
