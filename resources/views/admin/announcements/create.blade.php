@extends('layouts.admin')

@section('title', 'Tambah Pengumuman - Portal Fakultas Kedokteran')
@section('page-title', 'Form Tambah Pengumuman')

@section('header-actions')
    <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline btn-sm">
        <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
        <span>Kembali ke Daftar</span>
    </a>
@endsection

@section('admin-content')
    @include('admin.announcements._form', ['announcement' => null])
@endsection
