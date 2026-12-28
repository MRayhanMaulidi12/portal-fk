@extends('layouts.admin')

@section('title', 'Tambah Pengguna - Portal Fakultas Kedokteran')
@section('page-title', 'Form Tambah Pengguna')

@section('header-actions')
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm">
        <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
        <span>Kembali ke Daftar</span>
    </a>
@endsection

@section('admin-content')
    @include('admin.users._form', ['user' => null])
@endsection
