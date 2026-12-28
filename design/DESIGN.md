---
name: "Portal Fakultas Kedokteran"
description: "Sistem desain bersih, profesional, dan mudah dibaca untuk portal akademik Fakultas Kedokteran dengan palet hijau tua, latar putih, aksen kuning emas, dan satu jenis huruf sans-serif."
---

## Overview

Portal Fakultas Kedokteran mengusung gaya **Corporate / Modern Academic** yang bersih, terpercaya, dan mudah dipindai oleh calon mahasiswa, sivitas akademika, tenaga medis, serta masyarakat umum. Hierarki tipografi yang tegas, ruang putih yang lapang, dan struktur grid yang rapi memastikan informasi akademik, berita penelitian, pengumuman resmi, dan jadwal webinar tersaji dengan kejelasan tinggi baik pada layar desktop (1366 px) maupun mobile (360 px).

## Colors

Palet warna berpusat pada **Hijau Tua** (`#0E4D3A`) sebagai warna utama yang melambangkan integritas akademik dan dunia kedokteran, dipadukan dengan **latar putih bersih** (`#FFFFFF`) untuk kenyamanan baca maksimal, serta **Kuning Emas** (`#D4A017`) sebagai aksen terukur untuk penanda status, sorotan utama, dan penekanan visual.

- **Primary:** Hijau tua untuk bilah navigasi, tombol aksi utama, dan penanda identitas fakultas.
- **Secondary / Gold Accent:** Kuning emas untuk lencana kategori, garis aksen halus, dan penyorotan informasi penting.
- **Surface:** Putih bersih sebagai latar utama dengan variasi abu-abu kehijauan sangat lembut (`#F4F7F5`, `#ECF1EE`) untuk membedakan kartu dan area konten tanpa garis tebal.

```yaml
colors:
  gold: "#D4A017"
  gold-soft: "#FFF4D6"
  on-gold-soft: "#4A3500"
  success: "#1B6E47"
  on-success: "#FFFFFF"
  warning: "#B25E09"
  on-warning: "#FFFFFF"
  light:
    primary: "#0E4D3A"
    on-primary: "#FFFFFF"
    primary-container: "#D6EFE4"
    on-primary-container: "#002116"
    secondary: "#795900"
    on-secondary: "#FFFFFF"
    secondary-container: "#FEC73F"
    on-secondary-container: "#3F2E00"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FFFFFF"
    on-background: "#191C1A"
    surface: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F4F7F5"
    surface-container: "#ECF1EE"
    surface-container-high: "#E3E9E5"
    surface-container-highest: "#D8E0DB"
    on-surface: "#191C1A"
    surface-variant: "#DBE5DE"
    on-surface-variant: "#404944"
    outline: "#707974"
    outline-variant: "#C4CEC8"
    inverse-surface: "#2E312F"
    inverse-on-surface: "#EFF1EE"
```

## Typography

Sistem desain ini menggunakan **satu jenis huruf sans-serif**, yaitu **Source Sans 3**, untuk seluruh peran judul, isi teks, label navigasi, hingga angka tabel (`tabular-nums`). Keterbacaan tinggi pada ukuran kecil dan dukungan penuh karakter bahasa Indonesia menjadikannya ideal untuk konten akademik dan formulir administratif.

```yaml
typography:
  display-lg:
    fontFamily: "Source Sans 3"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Source Sans 3"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Source Sans 3"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Source Sans 3"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Source Sans 3"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Source Sans 3"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Source Sans 3"
    fontSize: 17px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Source Sans 3"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Source Sans 3"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Source Sans 3"
    fontSize: 15px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Source Sans 3"
    fontSize: 13px
    fontWeight: 600
    lineHeight: 18px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Source Sans 3"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.25px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid (1240px)** pada desktop (1366 px) dengan 12 kolom dan gutter 24 px, serta **Fluid Grid 1 kolom** pada mobile (360 px) dengan margin sisi 16 px. Skala spasi berbasis kelipatan 4 px dan 8 px menjaga ritme vertikal yang konsisten antar bagian.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 56px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layers** dan **Low-Contrast Outlines** (`outline-variant`), bukan bayangan berat. Kartu informasi menggunakan latar putih atau `surface-container-low` dengan garis tepi tipis 1 px agar tampilan tetap ringan, bersih, dan modern.

## Shapes

Sudut membulat dirancang moderat dan profesional: tombol dan input menggunakan radius `8px`, kartu artikel dan panel konten menggunakan `12px`, dan lencana status menggunakan `9999px` (pill).

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat cepat dan fungsional untuk umpan balik interaksi (hover tombol, fokus input, buka menu mobile) tanpa efek dekoratif yang mengganggu fokus membaca.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 240ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Nada Bahasa:** Formal-hangat, informatif, dan lugas dalam bahasa Indonesia baku. Hindari kalimat promosi berlebihan.
- **Kapitalisasi:** Gunakan *Sentence case* untuk judul berita dan paragraf, serta *Title Case* ringkas untuk item menu navigasi dan label tombol.
- **Label Aksi:** Gunakan kata kerja yang jelas seperti *Lihat Detail*, *Daftar Webinar*, *Baca Selengkapnya*, *Simpan Data*.
- **Format Tanggal & Angka:** Gunakan format tanggal Indonesia (`24 Desember 2026`) dan angka `tabular-nums` untuk kuota, waktu, dan nomor halaman.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
