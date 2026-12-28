@extends('layouts.admin')

@section('title', 'Daftar Program Studi - Portal Fakultas Kedokteran')
@section('page-title', 'Daftar Program Studi')

@section('header-actions')
    <a href="{{ route('admin.study-programs.create') }}" class="btn btn-primary btn-sm">
        <span class="material-symbols-outlined" aria-hidden="true">add</span>
        <span>Tambah Program Studi</span>
    </a>
@endsection

@section('admin-content')
    <div class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Program Studi</th>
                        <th>Jenjang</th>
                        <th class="align-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($studyPrograms as $item)
                        <tr>
                            <td>
                                <div class="table-title">{{ $item->name }}</div>
                                <div class="table-sub">/{{ $item->slug }}</div>
                            </td>
                            <td><span class="badge badge-gold">{{ $item->degree }}</span></td>
                            <td>
                                <div class="cell-actions">
                                    <a href="{{ route('admin.study-programs.edit', $item) }}" class="btn btn-outline btn-sm">Ubah</a>
                                    <form method="POST" action="{{ route('admin.study-programs.destroy', $item) }}" onsubmit="return confirm('Hapus program studi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-state">Belum ada data program studi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <p class="table-footer-text">
                Menampilkan {{ $studyPrograms->firstItem() ?? 0 }}–{{ $studyPrograms->lastItem() ?? 0 }} dari {{ $studyPrograms->total() }} program studi
            </p>
            {{ $studyPrograms->links('admin.partials.pagination') }}
        </div>
    </div>
@endsection
