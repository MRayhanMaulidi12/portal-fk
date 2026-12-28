@php
    $editing = $announcement !== null;
    $publishedAt = old('published_at', $announcement?->published_at?->format('Y-m-d'));
@endphp

<form
    method="POST"
    action="{{ $editing ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
    class="form-card"
>
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="field">
        <label for="title">Judul Pengumuman</label>
        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title', $announcement?->title) }}"
            required
            class="@error('title') input-error @enderror"
        >
        <p class="help-text">Slug URL akan dibuat otomatis dan unik dari judul.</p>
        @error('title')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="field field-small">
        <label for="published_at">Tanggal Terbit</label>
        <input
            id="published_at"
            name="published_at"
            type="date"
            value="{{ $publishedAt }}"
            class="@error('published_at') input-error @enderror"
        >
        <p class="help-text">Kosongkan jika pengumuman masih berupa draf.</p>
        @error('published_at')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="body">Isi Pengumuman</label>
        <textarea id="body" name="body" rows="7" required class="@error('body') input-error @enderror">{{ old('body', $announcement?->body) }}</textarea>
        @error('body')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <span class="material-symbols-outlined" aria-hidden="true">save</span>
            <span>Simpan Pengumuman</span>
        </button>
        <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>
