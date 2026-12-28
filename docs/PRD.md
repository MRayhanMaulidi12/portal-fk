# PRD: Portal Fakultas Kedokteran

**Nama:** Muhammad Rayhan Maulidi · **NIM:** C030325086 · **Project:** 20

## 1. Tujuan
Membangun portal Fakultas Kedokteran untuk menyampaikan informasi fakultas dan mengelola webinar beserta pendaftaran peserta.

**Pengguna:** pengunjung (tanpa login), admin, dan editor.

**Stack:** Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL dan Storage di Supabase, deploy di Vercel.

## 2. Fitur Publik
- Beranda: hero, sambutan dekan, berita terbaru, pengumuman, footer.
- Halaman visi-misi, program studi (daftar dan detail dengan slug), dan fasilitas.
- Berita dan pengumuman: daftar berpaginasi dan halaman detail dengan slug.
- Kalender webinar: daftar berpaginasi, filter bulan, dan halaman detail dengan slug.
- Form pendaftaran webinar: nama, email, nomor HP, asal institusi.

## 3. Fitur Admin
- Login dan logout.
- CRUD berita, pengumuman, program studi, fasilitas, dan webinar.
- Ubah profil fakultas: hero, sambutan, visi-misi, dan footer.
- Lihat dan hapus data pendaftar per webinar.
- Kelola pengguna (tambah, ubah, hapus, atur role).

## 4. Hak Akses
| Modul | Admin | Editor |
|---|---|---|
| Berita dan pengumuman | Ya | Ya |
| Program studi, fasilitas, profil fakultas | Ya | Tidak |
| Webinar dan pendaftar | Ya | Tidak |
| Manajemen pengguna | Ya | Tidak (403) |

## 5. Data
| Tabel | Kolom utama |
|---|---|
| users | name, email, password, role (admin/editor) |
| news | title, slug (unik), body, image, published_at |
| announcements | title, slug (unik), body, published_at |
| study_programs | name, slug (unik), degree, description |
| facilities | name, description, image |
| site_settings | key (unik), value |
| webinars | title, slug (unik), speaker, description, starts_at, registration_deadline, quota, poster |
| registrations | webinar_id, name, email, phone, institution |

Relasi: satu webinar memiliki banyak registrations.

## 6. Aturan
- Semua input divalidasi di server.
- Berita dan pengumuman tampil di publik hanya jika `published_at` sudah terisi dan tidak di masa depan.
- Satu email hanya bisa mendaftar satu kali per webinar.
- Pendaftaran ditolak jika kuota penuh atau batas waktu sudah lewat.
- Data pendaftar hanya bisa dilihat admin.
- Gambar: JPG atau PNG, maksimal 2 MB.
- File `.env`, API key, dan password tidak diunggah ke GitHub.
- Data API Supabase dinonaktifkan.

## 7. Kriteria Selesai
- [ ] Semua fitur publik dan admin di atas berjalan.
- [ ] Role admin dan editor sesuai tabel hak akses.
- [ ] Konten publik memakai paginasi dan slug unik.
- [ ] Minimal 5 feature test lulus: (1) editor mendapat 403 di manajemen pengguna, (2) tamu tidak bisa membuka admin, (3) pendaftaran berhasil, (4) email ganda ditolak, (5) pendaftaran ditolak saat kuota penuh.
- [ ] Tampilan rapi pada lebar 360 px dan 1366 px.
- [ ] Berjalan di PostgreSQL Supabase, gambar tersimpan di Supabase Storage.
- [ ] Situs dapat diakses di Vercel.
