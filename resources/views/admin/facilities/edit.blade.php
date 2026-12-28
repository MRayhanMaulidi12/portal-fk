@extends('layouts.admin')

@section('title', 'Ubah Fasilitas - Portal Fakultas Kedokteran')
@section('page-title', 'Form Ubah Fasilitas')

@section('header-actions')
    <a href="{{ route('admin.facilities.index') }}" class="btn btn-outline btn-sm">
        <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
        <span>Kembali ke Daftar</span>
    </a>
@endsection

@section('admin-content')
    @include('admin.facilities._form', ['facility' => $facility])
@endsection
