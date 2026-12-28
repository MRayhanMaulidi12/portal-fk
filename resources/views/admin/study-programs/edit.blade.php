@extends('layouts.admin')

@section('title', 'Ubah Program Studi - Portal Fakultas Kedokteran')
@section('page-title', 'Form Ubah Program Studi')

@section('header-actions')
    <a href="{{ route('admin.study-programs.index') }}" class="btn btn-outline btn-sm">
        <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
        <span>Kembali ke Daftar</span>
    </a>
@endsection

@section('admin-content')
    @include('admin.study-programs._form', ['studyProgram' => $studyProgram])
@endsection
