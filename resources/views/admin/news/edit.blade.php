@extends('layouts.admin')

@section('title', 'Ubah Berita - Portal Fakultas Kedokteran')
@section('page-title', 'Form Ubah Berita')

@section('header-actions')
    <a href="{{ route('admin.news.index') }}" class="btn btn-outline btn-sm">
        <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
        <span>Kembali ke Daftar</span>
    </a>
@endsection

@section('admin-content')
    @include('admin.news._form', ['news' => $news])
@endsection
