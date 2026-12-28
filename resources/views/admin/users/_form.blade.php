@php
    $editing = $user !== null;
@endphp

<form
    method="POST"
    action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}"
    class="form-card"
    autocomplete="off"
>
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="field">
        <label for="name">Nama Lengkap</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $user?->name) }}"
            placeholder="Nama pengguna"
            required
            class="@error('name') input-error @enderror"
        >
        @error('name')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="email">Email</label>
        <input
            id="email"
            name="email"
            type="email"
            value="{{ old('email', $user?->email) }}"
            placeholder="nama@fk-nusantara.ac.id"
            required
            class="@error('email') input-error @enderror"
        >
        @error('email')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="password">Kata Sandi</label>
        <input
            id="password"
            name="password"
            type="password"
            placeholder="{{ $editing ? 'Kosongkan jika tidak ingin mengubah kata sandi' : 'Minimal 8 karakter' }}"
            @required(! $editing)
            class="@error('password') input-error @enderror"
        >
        <p class="help-text">
            {{ $editing ? 'Isi hanya jika ingin mengganti kata sandi pengguna.' : 'Gunakan minimal 8 karakter.' }}
        </p>
        @error('password')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="field field-small">
        <label for="role">Role Pengguna</label>
        <select id="role" name="role" required class="@error('role') input-error @enderror">
            <option value="admin" @selected(old('role', $user?->role ?? 'editor') === 'admin')>Admin</option>
            <option value="editor" @selected(old('role', $user?->role ?? 'editor') === 'editor')>Editor</option>
        </select>
        @error('role')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <span class="material-symbols-outlined" aria-hidden="true">save</span>
            <span>Simpan Pengguna</span>
        </button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>
