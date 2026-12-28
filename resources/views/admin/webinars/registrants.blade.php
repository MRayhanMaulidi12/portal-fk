@extends('layouts.admin')

@section('title', 'Pendaftar Webinar - Portal Fakultas Kedokteran')
@section('page-title', 'Daftar Pendaftar Webinar')

@section('header-actions')
    <a href="{{ route('admin.webinars.index') }}" class="btn btn-outline btn-sm">
        <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
        <span>Kembali ke Daftar Webinar</span>
    </a>
@endsection

@section('admin-content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">{{ $webinar->title }}</h2>
                <p class="muted" style="margin:4px 0 0;">
                    {{ $webinar->speaker }} • {{ $webinar->starts_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                </p>
            </div>
        </div>

        <div class="detail-grid detail-grid-3">
            <div class="meta-card">
                <span class="meta-label">Total Pendaftar</span>
                <span class="meta-value">{{ $registeredCount }}</span>
                <span class="meta-sub">orang terdaftar</span>
            </div>
            <div class="meta-card">
                <span class="meta-label">Kuota</span>
                <span class="meta-value">{{ $webinar->quota }}</span>
                <span class="meta-sub">kursi tersedia</span>
            </div>
            <div class="meta-card">
                <span class="meta-label">Batas Pendaftaran</span>
                <span class="meta-value" style="font-size:15px;">
                    {{ $webinar->registration_deadline?->locale('id')->translatedFormat('d M Y, H:i') }}
                </span>
                <span class="meta-sub">waktu batas pendaftaran</span>
            </div>
        </div>
    </section>

    <div class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Nomor HP</th>
                        <th>Asal Institusi</th>
                        <th class="align-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $registration)
                        <tr>
                            <td class="table-title">{{ $registration->name }}</td>
                            <td class="table-sub">{{ $registration->email }}</td>
                            <td class="table-sub" style="font-variant-numeric:tabular-nums;">{{ $registration->phone }}</td>
                            <td>{{ $registration->institution }}</td>
                            <td>
                                <div class="cell-actions">
                                    <form method="POST" action="{{ route('admin.webinars.registrants.destroy', [$webinar, $registration]) }}" onsubmit="return confirm('Hapus data pendaftar ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">Belum ada pendaftar untuk webinar ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <p class="table-footer-text">
                Menampilkan {{ $registrations->firstItem() ?? 0 }}–{{ $registrations->lastItem() ?? 0 }} dari {{ $registrations->total() }} pendaftar
            </p>
            {{ $registrations->links('admin.partials.pagination') }}
        </div>
    </div>
@endsection
