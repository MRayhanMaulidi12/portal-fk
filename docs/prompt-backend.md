# Prompt Backend (OpenCode)

## Tahap 1: database, login, dan role

Baca AGENTS.md dan docs/PRD.md. Kerjakan hanya tahap ini:
1. Buat migration, model, relasi, dan factory untuk semua tabel di PRD, termasuk webinars dan registrations. Email pendaftar unik per webinar.
2. Buat seeder data contoh serta satu akun admin (admin@example.com) dan satu akun editor (editor@example.com). Password diambil dari variabel SEED_PASSWORD di .env lewat file config, jangan ditulis di kode.
3. Buat login dan logout sederhana dengan Blade tanpa paket tambahan, dengan pembatasan percobaan login.
4. Buat middleware role admin dan editor.
Jalankan migrate dan seed tanpa menghapus database. Jelaskan file yang dibuat dengan bahasa sederhana.

## Tahap 2: CRUD admin, webinar, dan test

Baca AGENTS.md dan docs/PRD.md. Lanjutkan:
1. CRUD admin untuk berita, pengumuman, program studi, fasilitas, webinar, profil fakultas, dan pengguna. Gunakan Form Request dan paginasi. Slug unik dibuat otomatis.
2. Lihat dan hapus pendaftar per webinar.
3. Logika pendaftaran webinar: tolak email ganda, kuota penuh, atau batas waktu lewat.
4. Editor hanya boleh mengelola berita dan pengumuman.
5. Buat minimal 5 feature test sesuai kriteria selesai di PRD, lalu jalankan php artisan test.
Ikuti desain di folder design/. Jelaskan file yang dibuat dengan bahasa sederhana.
