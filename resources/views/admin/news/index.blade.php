@extends('layouts.admin')

@section('title', 'Daftar Berita - Portal Fakultas Kedokteran')
@section('page-title', 'Daftar Data Berita')

@section('header-actions')
    <a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-sm">
        <span class="material-symbols-outlined" aria-hidden="true">add</span>
        <span>Tambah Berita</span>
    </a>
@endsection

@section('admin-content')
    <div class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Judul Berita</th>
                        <th>Tanggal Terbit</th>
                        <th>Status</th>
                        <th class="align-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($news as $item)
                        <tr>
                            <td>
                                <div class="table-title">{{ $item->title }}</div>
                                <div class="table-sub">/{{ $item->slug }}</div>
                            </td>
                            <td class="table-sub">
                                {{ $item->published_at ? $item->published_at->locale('id')->translatedFormat('d M Y') : '-' }}
                            </td>
                            <td>
                                @if ($item->published_at && $item->published_at->isFuture())
                                    <span class="badge badge-neutral">Terjadwal</span>
                                @elseif ($item->published_at)
                                    <span class="badge badge-green">Terbit</span>
                                @else
                                    <span class="badge badge-neutral">Draf</span>
                                @endif
                            </td>
                            <td>
                                <div class="cell-actions">
                                    <a href="{{ route('admin.news.edit', $item) }}" class="btn btn-outline btn-sm">Ubah</a>
                                    <form method="POST" action="{{ route('admin.news.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">Belum ada data berita.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <p class="table-footer-text">
                Menampilkan {{ $news->firstItem() ?? 0 }}–{{ $news->lastItem() ?? 0 }} dari {{ $news->total() }} berita
            </p>
            {{ $news->links('admin.partials.pagination') }}
        </div>
    </div>
@endsection
