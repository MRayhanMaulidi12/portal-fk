@php
    $editing = $webinar !== null;
    $startsAt = old('starts_at', $webinar?->starts_at?->format('Y-m-d\TH:i'));
    $deadline = old('registration_deadline', $webinar?->registration_deadline?->format('Y-m-d\TH:i'));
@endphp

<form
    method="POST"
    action="{{ $editing ? route('admin.webinars.update', $webinar) : route('admin.webinars.store') }}"
    enctype="multipart/form-data"
    class="form-card"
>
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="field">
        <label for="title">Judul Webinar</label>
        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title', $webinar?->title) }}"
            required
            class="@error('title') input-error @enderror"
        >
        <p class="help-text">Slug URL akan dibuat otomatis dan unik dari judul.</p>
        @error('title')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="speaker">Pembicara</label>
        <input
            id="speaker"
            name="speaker"
            type="text"
            value="{{ old('speaker', $webinar?->speaker) }}"
            required
            class="@error('speaker') input-error @enderror"
        >
        @error('speaker')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-grid form-grid-2">
        <div class="field">
            <label for="starts_at">Waktu Mulai</label>
            <input
                id="starts_at"
                name="starts_at"
                type="datetime-local"
                value="{{ $startsAt }}"
                required
                class="@error('starts_at') input-error @enderror"
            >
            @error('starts_at')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="registration_deadline">Batas Pendaftaran</label>
            <input
                id="registration_deadline"
                name="registration_deadline"
                type="datetime-local"
                value="{{ $deadline }}"
                required
                class="@error('registration_deadline') input-error @enderror"
            >
            @error('registration_deadline')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="field field-small">
        <label for="quota">Kuota Peserta</label>
        <input
            id="quota"
            name="quota"
            type="number"
            min="1"
            value="{{ old('quota', $webinar?->quota ?? 50) }}"
            required
            class="@error('quota') input-error @enderror"
        >
        @error('quota')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="6" required class="@error('description') input-error @enderror">{{ old('description', $webinar?->description) }}</textarea>
        @error('description')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="poster">Poster Webinar</label>
        <input id="poster" name="poster" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="@error('poster') input-error @enderror">
        <p class="help-text">Format JPG atau PNG, maksimal 2 MB.</p>
        @error('poster')
            <p class="error-text">{{ $message }}</p>
        @enderror

        @if ($webinar?->posterUrl())
            <div class="current-image">
                <span>Poster saat ini:</span>
                <img src="{{ $webinar->posterUrl() }}" alt="Poster webinar {{ $webinar->title }}" class="image-preview">
            </div>
        @endif
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <span class="material-symbols-outlined" aria-hidden="true">save</span>
            <span>Simpan Webinar</span>
        </button>
        <a href="{{ route('admin.webinars.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>
