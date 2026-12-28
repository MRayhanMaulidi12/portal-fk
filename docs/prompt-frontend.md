# Prompt Frontend (OpenCode)

Baca AGENTS.md, docs/PRD.md, dan folder design/. Bangun semua halaman publik:
1. Beranda, visi-misi, program studi (daftar dan detail), fasilitas.
2. Berita dan pengumuman (daftar berpaginasi dan detail dengan slug), hanya yang sudah terbit.
3. Kalender webinar (filter bulan, paginasi) dan detail webinar dengan form pendaftaran, pesan berhasil, pesan gagal, dan status "Kuota Penuh".

Aturan:
- Ikuti desain di design/screens (versi desktop dan mobile). Jadikan satu tampilan Blade responsif untuk 360 px dan 1366 px.
- Gunakan Blade layout dan komponen, Tailwind CSS, dan Alpine.js lewat Vite, bukan Tailwind CDN.
- Semua data diambil dari database, dan logika pendaftaran yang sudah ada dipakai kembali.
- Jangan ubah fitur admin. Jangan menambah fitur di luar PRD.
Setelah selesai, jalankan npm run build dan php artisan test, lalu jelaskan file yang dibuat dengan bahasa sederhana.
