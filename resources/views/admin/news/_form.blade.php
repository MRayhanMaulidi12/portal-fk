@php
    $editing = $news !== null;
    $publishedAt = old('published_at', $news?->published_at?->format('Y-m-d'));
@endphp

<form
    method="POST"
    action="{{ $editing ? route('admin.news.update', $news) : route('admin.news.store') }}"
    enctype="multipart/form-data"
    class="form-card"
>
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="field">
        <label for="title">Judul Berita</label>
        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title', $news?->title) }}"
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
        <p class="help-text">Kosongkan jika berita masih berupa draf.</p>
        @error('published_at')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="body">Isi Berita</label>
        <textarea id="body" name="body" rows="7" required class="@error('body') input-error @enderror">{{ old('body', $news?->body) }}</textarea>
        @error('body')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="image">Gambar Sampul</label>
        <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="@error('image') input-error @enderror">
        <p class="help-text">Format JPG atau PNG, maksimal 2 MB.</p>
        @error('image')
            <p class="error-text">{{ $message }}</p>
        @enderror

        @if ($news?->imageUrl())
            <div class="current-image">
                <span>Gambar saat ini:</span>
                <img src="{{ $news->imageUrl() }}" alt="Gambar berita {{ $news->title }}" class="image-preview">
            </div>
        @endif
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <span class="material-symbols-outlined" aria-hidden="true">save</span>
            <span>Simpan Berita</span>
        </button>
        <a href="{{ route('admin.news.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>
