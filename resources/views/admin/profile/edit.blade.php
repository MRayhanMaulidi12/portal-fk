@extends('layouts.admin')

@section('title', 'Profil Fakultas - Portal Fakultas Kedokteran')
@section('page-title', 'Profil Fakultas')

@section('admin-content')
    <form method="POST" action="{{ route('admin.profile.update') }}" class="form-card">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="hero_title">Judul Hero</label>
            <input
                id="hero_title"
                name="hero_title"
                type="text"
                value="{{ old('hero_title', $settings->get('hero_title')) }}"
                required
                class="@error('hero_title') input-error @enderror"
            >
            @error('hero_title')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="hero_subtitle">Subjudul Hero</label>
            <textarea id="hero_subtitle" name="hero_subtitle" rows="3" required class="@error('hero_subtitle') input-error @enderror">{{ old('hero_subtitle', $settings->get('hero_subtitle')) }}</textarea>
            @error('hero_subtitle')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="dean_welcome">Sambutan Dekan</label>
            <textarea id="dean_welcome" name="dean_welcome" rows="5" required class="@error('dean_welcome') input-error @enderror">{{ old('dean_welcome', $settings->get('dean_welcome')) }}</textarea>
            @error('dean_welcome')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="vision">Visi</label>
            <textarea id="vision" name="vision" rows="4" required class="@error('vision') input-error @enderror">{{ old('vision', $settings->get('vision')) }}</textarea>
            @error('vision')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="mission">Misi</label>
            <textarea id="mission" name="mission" rows="5" required class="@error('mission') input-error @enderror">{{ old('mission', $settings->get('mission')) }}</textarea>
            <p class="help-text">Pisahkan setiap poin misi dengan baris baru.</p>
            @error('mission')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="footer">Teks Footer</label>
            <textarea id="footer" name="footer" rows="3" required class="@error('footer') input-error @enderror">{{ old('footer', $settings->get('footer')) }}</textarea>
            @error('footer')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <span class="material-symbols-outlined" aria-hidden="true">save</span>
                <span>Simpan Profil</span>
            </button>
        </div>
    </form>
@endsection
