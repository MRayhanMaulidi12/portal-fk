@extends('layouts.admin')

@section('title', 'Daftar Webinar - Portal Fakultas Kedokteran')
@section('page-title', 'Daftar Webinar')

@section('header-actions')
    <a href="{{ route('admin.webinars.create') }}" class="btn btn-primary btn-sm">
        <span class="material-symbols-outlined" aria-hidden="true">add</span>
        <span>Tambah Webinar</span>
    </a>
@endsection

@section('admin-content')
    <div class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Judul Webinar</th>
                        <th>Jadwal</th>
                        <th>Peserta</th>
                        <th class="align-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($webinars as $item)
                        <tr>
                            <td>
                                <div class="table-title">{{ $item->title }}</div>
                                <div class="table-sub">{{ $item->speaker }}</div>
                            </td>
                            <td class="table-sub" style="font-variant-numeric:tabular-nums;">
                                {{ $item->starts_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td>
                                <span class="badge {{ $item->registrations_count >= $item->quota ? 'badge-red' : 'badge-green' }}">
                                    {{ $item->registrations_count }} / {{ $item->quota }}
                                </span>
                                <div class="table-sub">pendaftar</div>
                            </td>
                            <td>
                                <div class="cell-actions">
                                    <a href="{{ route('admin.webinars.registrants.index', $item) }}" class="btn btn-gold btn-sm">Pendaftar</a>
                                    <a href="{{ route('admin.webinars.edit', $item) }}" class="btn btn-outline btn-sm">Ubah</a>
                                    <form method="POST" action="{{ route('admin.webinars.destroy', $item) }}" onsubmit="return confirm('Hapus webinar ini beserta data pendaftarnya?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">Belum ada data webinar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <p class="table-footer-text">
                Menampilkan {{ $webinars->firstItem() ?? 0 }}–{{ $webinars->lastItem() ?? 0 }} dari {{ $webinars->total() }} webinar
            </p>
            {{ $webinars->links('admin.partials.pagination') }}
        </div>
    </div>
@endsection
