@php
    $editing = $studyProgram !== null;
@endphp

<form
    method="POST"
    action="{{ $editing ? route('admin.study-programs.update', $studyProgram) : route('admin.study-programs.store') }}"
    class="form-card"
>
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="field">
        <label for="name">Nama Program Studi</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $studyProgram?->name) }}"
            required
            class="@error('name') input-error @enderror"
        >
        <p class="help-text">Slug URL akan dibuat otomatis dan unik dari nama program studi.</p>
        @error('name')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="field field-small">
        <label for="degree">Jenjang</label>
        <input
            id="degree"
            name="degree"
            type="text"
            value="{{ old('degree', $studyProgram?->degree) }}"
            placeholder="Contoh: S1, S2, Profesi"
            required
            class="@error('degree') input-error @enderror"
        >
        @error('degree')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="6" required class="@error('description') input-error @enderror">{{ old('description', $studyProgram?->description) }}</textarea>
        @error('description')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <span class="material-symbols-outlined" aria-hidden="true">save</span>
            <span>Simpan Program Studi</span>
        </button>
        <a href="{{ route('admin.study-programs.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>
