# Export Desain Stitch — Portal Fakultas Kedokteran

Ekspor versi terbaru dari proyek Google Stitch **Portal Fakultas Kedokteran** (`projects/9824873275875209234`, terakhir diperbarui `2026-12-28T08:50:57Z`).

Tidak ada perubahan desain yang dilakukan dan tidak ada API key maupun kredensial yang disimpan di dalam folder ini.

## Struktur Folder

- `DESIGN.md` — Dokumentasi sistem desain (palet warna, tipografi `Source Sans 3`, spasi, radius, komponen).
- `tailwind.config.js` — Konfigurasi Tailwind CSS yang direferensikan langsung oleh setiap file HTML (`../../tailwind.config.js`).
- `components/` — Potongan komponen kanonis (`badge.html`, `button.html`, `card.html`, `typography.html`).
- `images/` — 11 aset gambar JPG yang direferensikan langsung oleh halaman HTML (`../../images/*.jpg`).
- `uploads/` — Dokumen prompt desain awal (`prompt-desain-7fcd63.md`).
- `screens/` — 34 file HTML halaman versi terbaru (17 halaman × desktop & mobile).
- `screenshots/` — 34 gambar WebP hasil render penuh resmi dari Stitch untuk setiap halaman pada lebar `1366 px` (desktop) dan `360 px` (mobile).

> Karena struktur folder `screens/<slug>/` mempertahankan path relatif `../../tailwind.config.js` dan `../../images/*.jpg`, setiap file HTML dapat dibuka langsung secara lokal. (Font `Source Sans 3`, ikon `Material Symbols`, dan Tailwind CDN tetap memerlukan koneksi internet.)

## Daftar Halaman

### Publik

| Halaman | Viewport | File HTML | Gambar Render | Ukuran Render |
|---|---|---|---|---|
| Beranda | Desktop | `screens/beranda-desktop/BerandaDesktop.html` | `screenshots/beranda-desktop.webp` | 1366 × 2537 |
| Beranda | Mobile | `screens/beranda-mobile/BerandaMobile.html` | `screenshots/beranda-mobile.webp` | 360 × 2786 |
| Visi dan Misi | Desktop | `screens/visi-misi-desktop/VisiMisiDesktop.html` | `screenshots/visi-misi-desktop.webp` | 1366 × 1904 |
| Visi dan Misi | Mobile | `screens/visi-misi-mobile/VisiMisiMobile.html` | `screenshots/visi-misi-mobile.webp` | 360 × 1944 |
| Program Studi — Daftar | Desktop | `screens/program-studi-daftar-desktop/ProgramStudiDaftarDesktop.html` | `screenshots/program-studi-daftar-desktop.webp` | 1366 × 1230 |
| Program Studi — Daftar | Mobile | `screens/program-studi-daftar-mobile/ProgramStudiDaftarMobile.html` | `screenshots/program-studi-daftar-mobile.webp` | 360 × 1394 |
| Program Studi — Detail | Desktop | `screens/program-studi-detail-desktop/ProgramStudiDetailDesktop.html` | `screenshots/program-studi-detail-desktop.webp` | 1366 × 1024 |
| Program Studi — Detail | Mobile | `screens/program-studi-detail-mobile/ProgramStudiDetailMobile.html` | `screenshots/program-studi-detail-mobile.webp` | 360 × 902 |
| Fasilitas | Desktop | `screens/fasilitas-desktop/FasilitasDesktop.html` | `screenshots/fasilitas-desktop.webp` | 1366 × 1448 |
| Fasilitas | Mobile | `screens/fasilitas-mobile/FasilitasMobile.html` | `screenshots/fasilitas-mobile.webp` | 360 × 1856 |
| Berita — Daftar | Desktop | `screens/berita-daftar-desktop/BeritaDaftarDesktop.html` | `screenshots/berita-daftar-desktop.webp` | 1366 × 1561 |
| Berita — Daftar | Mobile | `screens/berita-daftar-mobile/BeritaDaftarMobile.html` | `screenshots/berita-daftar-mobile.webp` | 360 × 1969 |
| Berita — Detail | Desktop | `screens/berita-detail-desktop/BeritaDetailDesktop.html` | `screenshots/berita-detail-desktop.webp` | 1366 × 1457 |
| Berita — Detail | Mobile | `screens/berita-detail-mobile/BeritaDetailMobile.html` | `screenshots/berita-detail-mobile.webp` | 360 × 1267 |
| Pengumuman — Daftar | Desktop | `screens/pengumuman-daftar-desktop/PengumumanDaftarDesktop.html` | `screenshots/pengumuman-daftar-desktop.webp` | 1366 × 1841 |
| Pengumuman — Daftar | Mobile | `screens/pengumuman-daftar-mobile/PengumumanDaftarMobile.html` | `screenshots/pengumuman-daftar-mobile.webp` | 360 × 1293 |
| Pengumuman — Detail | Desktop | `screens/pengumuman-detail-desktop/PengumumanDetailDesktop.html` | `screenshots/pengumuman-detail-desktop.webp` | 1366 × 1305 |
| Pengumuman — Detail | Mobile | `screens/pengumuman-detail-mobile/PengumumanDetailMobile.html` | `screenshots/pengumuman-detail-mobile.webp` | 360 × 1225 |
| Kalender Webinar | Desktop | `screens/webinar-kalender-desktop/WebinarKalenderDesktop.html` | `screenshots/webinar-kalender-desktop.webp` | 1366 × 1713 |
| Kalender Webinar | Mobile | `screens/webinar-kalender-mobile/WebinarKalenderMobile.html` | `screenshots/webinar-kalender-mobile.webp` | 360 × 1665 |
| Detail Webinar | Desktop | `screens/webinar-detail-desktop/WebinarDetailDesktop.html` | `screenshots/webinar-detail-desktop.webp` | 1366 × 1412 |
| Detail Webinar | Mobile | `screens/webinar-detail-mobile/WebinarDetailMobile.html` | `screenshots/webinar-detail-mobile.webp` | 360 × 1701 |

### Admin

| Halaman | Viewport | File HTML | Gambar Render | Ukuran Render |
|---|---|---|---|---|
| Admin — Login | Desktop | `screens/admin-login-desktop/AdminLoginDesktop.html` | `screenshots/admin-login-desktop.webp` | 1366 × 1024 |
| Admin — Login | Mobile | `screens/admin-login-mobile/AdminLoginMobile.html` | `screenshots/admin-login-mobile.webp` | 360 × 884 |
| Admin — Dashboard | Desktop | `screens/admin-dashboard-desktop/AdminDashboardDesktop.html` | `screenshots/admin-dashboard-desktop.webp` | 1366 × 1024 |
| Admin — Dashboard | Mobile | `screens/admin-dashboard-mobile/AdminDashboardMobile.html` | `screenshots/admin-dashboard-mobile.webp` | 360 × 884 |
| Admin — Daftar Berita | Desktop | `screens/admin-berita-daftar-desktop/AdminBeritaDaftarDesktop.html` | `screenshots/admin-berita-daftar-desktop.webp` | 1366 × 1024 |
| Admin — Daftar Berita | Mobile | `screens/admin-berita-daftar-mobile/AdminBeritaDaftarMobile.html` | `screenshots/admin-berita-daftar-mobile.webp` | 360 × 884 |
| Admin — Form Berita | Desktop | `screens/admin-berita-form-desktop/AdminBeritaFormDesktop.html` | `screenshots/admin-berita-form-desktop.webp` | 1366 × 1024 |
| Admin — Form Berita | Mobile | `screens/admin-berita-form-mobile/AdminBeritaFormMobile.html` | `screenshots/admin-berita-form-mobile.webp` | 360 × 884 |
| Admin — Pendaftar Webinar | Desktop | `screens/admin-webinar-pendaftar-desktop/AdminWebinarPendaftarDesktop.html` | `screenshots/admin-webinar-pendaftar-desktop.webp` | 1366 × 1024 |
| Admin — Pendaftar Webinar | Mobile | `screens/admin-webinar-pendaftar-mobile/AdminWebinarPendaftarMobile.html` | `screenshots/admin-webinar-pendaftar-mobile.webp` | 360 × 884 |
| Admin — Pengguna | Desktop | `screens/admin-pengguna-desktop/AdminPenggunaDesktop.html` | `screenshots/admin-pengguna-desktop.webp` | 1366 × 1024 |
| Admin — Pengguna | Mobile | `screens/admin-pengguna-mobile/AdminPenggunaMobile.html` | `screenshots/admin-pengguna-mobile.webp` | 360 × 884 |

## Sumber Proyek

- URL Stitch: https://stitch.google.com/projects/9824873275875209234
