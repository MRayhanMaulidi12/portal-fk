@extends('layouts.admin')

@section('title', 'Tambah Webinar - Portal Fakultas Kedokteran')
@section('page-title', 'Form Tambah Webinar')

@section('header-actions')
    <a href="{{ route('admin.webinars.index') }}" class="btn btn-outline btn-sm">
        <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
        <span>Kembali ke Daftar</span>
    </a>
@endsection

@section('admin-content')
    @include('admin.webinars._form', ['webinar' => null])
@endsection
