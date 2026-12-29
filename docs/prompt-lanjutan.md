# Prompt Lanjutan

## Stitch MCP (Antigravity)

List my Stitch projects.

Export proyek Stitch "Portal Fakultas Kedokteran" ke folder design/. Simpan HTML dan gambar setiap halaman versi terbaru, dengan nama file yang jelas. Jangan mengubah desain dan jangan menulis API key ke file proyek.

## Perbaikan teks form (OpenCode)

Di form pendaftaran webinar, hapus teks tentang tautan Zoom dan e-sertifikat lewat email. Jangan ubah yang lain.

## Supabase Storage (OpenCode)

Baca AGENTS.md. Buat unggahan gambar (berita, fasilitas, poster webinar) memakai disk dari env UPLOAD_DISK (default public), supaya bisa memakai Supabase Storage lewat driver s3. Saya izinkan memasang paket league/flysystem-aws-s3-v3. Gambar harus tampil dengan URL dari disk tersebut, dan gambar lama ikut dihapus saat diganti atau data dihapus. Tambahkan nama variabel tanpa nilai ke .env.example. Jangan membaca file .env atau .env.production. Jalankan php artisan test.

## Deploy Vercel (OpenCode)

Baca AGENTS.md. Siapkan deploy Laravel ini ke Vercel lewat impor GitHub, dengan runtime vercel-php@0.9.0 (PHP 8.5).
1. Buat vercel.json, api/index.php, dan .vercelignore.
2. Aset Vite di public/build harus tampil. File PHP dan .env tidak boleh tersaji sebagai file statis.
3. Di Vercel filesystem hanya bisa ditulis di /tmp: atur cache dan compiled view ke sana, LOG_CHANNEL=stderr, dan session pakai database.
4. Percayai proxy supaya URL memakai https.
Jangan membaca .env atau .env.production, dan jangan menulis rahasia di file. Jalankan npm run build dan php artisan test. Jelaskan perubahan dan daftar nama environment variable yang harus saya isi di Vercel.

## Perbaikan bug filter bulan (OpenCode)

Baca AGENTS.md. Ada bug di kalender webinar publik: webinar tanggal 1 Feb 2027 muncul di filter "Maret 2027". Hari ini tanggal 29, jadi kemungkinan parsing bulan format Y-m tanpa tanggal meluap ke bulan berikutnya. Periksa semua parsing bulan (tombol, dropdown, dan query), perbaiki, dan tambahkan feature test dengan Carbon::setTestNow('2026-12-29'). Jalankan php artisan test.
