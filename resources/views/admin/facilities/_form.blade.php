@php
    $editing = $facility !== null;
@endphp

<form
    method="POST"
    action="{{ $editing ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
    enctype="multipart/form-data"
    class="form-card"
>
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="field">
        <label for="name">Nama Fasilitas</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $facility?->name) }}"
            required
            class="@error('name') input-error @enderror"
        >
        @error('name')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="6" required class="@error('description') input-error @enderror">{{ old('description', $facility?->description) }}</textarea>
        @error('description')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="image">Gambar Fasilitas</label>
        <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="@error('image') input-error @enderror">
        <p class="help-text">Format JPG atau PNG, maksimal 2 MB.</p>
        @error('image')
            <p class="error-text">{{ $message }}</p>
        @enderror

        @if ($facility?->imageUrl())
            <div class="current-image">
                <span>Gambar saat ini:</span>
                <img src="{{ $facility->imageUrl() }}" alt="Gambar fasilitas {{ $facility->name }}" class="image-preview">
            </div>
        @endif
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <span class="material-symbols-outlined" aria-hidden="true">save</span>
            <span>Simpan Fasilitas</span>
        </button>
        <a href="{{ route('admin.facilities.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>
