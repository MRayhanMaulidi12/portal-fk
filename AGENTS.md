# AGENTS.md: Portal Fakultas Kedokteran

Baca `docs/PRD.md` sebelum mengerjakan tugas. PRD adalah acuan utama.

## Stack
Laravel 13, Blade, Tailwind CSS, Alpine.js. Database: MySQL (lokal), PostgreSQL Supabase (online). Deploy: Vercel.

## Aturan kerja
- Kerjakan satu fitur per langkah, lalu jelaskan file yang diubah dengan bahasa sederhana.
- Tanyakan dulu sebelum menambah paket baru atau fitur di luar PRD.
- Jangan membaca, menampilkan, atau meng-commit `.env`, API key, dan password.
- Jangan menjalankan perintah yang menghapus data (`migrate:fresh`, `db:wipe`) tanpa izin.

## Aturan kode
- Ikuti konvensi Laravel: controller, Form Request, Eloquent, dan migration.
- Migration dan query harus berjalan di MySQL dan PostgreSQL.
- Hak akses dicek di server (middleware atau policy): editor hanya berita dan pengumuman.
- Konten publik memakai paginasi dan slug unik.
- Unggahan gambar memakai filesystem Laravel agar bisa dipindah ke Supabase Storage.
- Tampilan rapi pada lebar 360 px dan 1366 px. Teks antarmuka berbahasa Indonesia.

## Selesai jika
`php artisan test` lulus dan fitur sesuai kriteria di PRD.
