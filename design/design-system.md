---
name: "Akademika Inovasi — Portal Pusat Inovasi & HKI"
description: "Sistem desain modern, bersih, dan berwibawa akademik untuk Portal Pusat Inovasi dan Hak Kekayaan Intelektual perguruan tinggi."
---

## Overview

**Akademika Inovasi** memadukan wibawa institusi pendidikan tinggi dengan energi riset dan komersialisasi teknologi masa depan. Antarmuka dirancang bersih, terstruktur, dan mudah dipindai oleh dosen, peneliti, mahasiswa, mitra industri, serta pengelola sentra HKI.

Gaya visual mengikuti pendekatan **Corporate / Modern** dengan ruang putih yang lega, hierarki tipografi yang tegas, serta penekanan data riset dan status HKI yang akurat tanpa dekorasi berlebihan.

## Colors

Palet menggunakan biru tua akademik (`primary` & `primary-container`) sebagai fondasi kepercayaan institusional, dipadukan dengan aksen teal inovasi (`secondary`) untuk tindakan utama dan sorotan teknologi, di atas permukaan putih bersih (`surface-container-lowest`) dan abu-abu sangat lembut (`surface`).

Warna status HKI didefinisikan secara eksplisit agar status paten, hak cipta, merek, dan desain industri dapat dibedakan seketika tanpa mengandalkan warna semata (selalu dipasangkan dengan label teks).

```yaml
colors:
  status-granted: "#15803D"
  status-granted-bg: "#DCFCE7"
  status-terdaftar: "#1D4ED8"
  status-terdaftar-bg: "#DBEAFE"
  status-diajukan: "#B45309"
  status-diajukan-bg: "#FEF3C7"
  status-draft: "#475569"
  status-draft-bg: "#F1F5F9"
  status-ditolak: "#B91C1C"
  status-ditolak-bg: "#FEE2E2"
  light:
    primary: "#001C40"
    on-primary: "#FFFFFF"
    primary-container: "#13315C"
    on-primary-container: "#D7E3FF"
    secondary: "#006A61"
    on-secondary: "#FFFFFF"
    secondary-container: "#86F2E4"
    on-secondary-container: "#003732"
    tertiary: "#301600"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#4F2700"
    on-tertiary-container: "#FFDCC3"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FAF9FD"
    on-background: "#1A1B1F"
    surface: "#FAF9FD"
    surface-dim: "#DAD9DE"
    surface-bright: "#FAF9FD"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F4F3F7"
    surface-container: "#EEEDF1"
    surface-container-high: "#E9E7EC"
    surface-container-highest: "#E3E2E6"
    on-surface: "#1A1B1F"
    surface-variant: "#E0E2EC"
    on-surface-variant: "#44474F"
    outline: "#747780"
    outline-variant: "#C4C6D0"
    inverse-surface: "#2F3034"
    inverse-on-surface: "#F1F0F4"
    inverse-primary: "#ADC7FB"
  dark:
    primary: "#ADC7FB"
    on-primary: "#12305B"
    primary-container: "#13315C"
    on-primary-container: "#D7E3FF"
    secondary: "#6BD8CB"
    on-secondary: "#003732"
    secondary-container: "#005049"
    on-secondary-container: "#B3FFF3"
    tertiary: "#FBB884"
    on-tertiary: "#4D2600"
    tertiary-container: "#4F2700"
    on-tertiary-container: "#FFDCC3"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#121316"
    on-background: "#E3E2E6"
    surface: "#121316"
    surface-dim: "#121316"
    surface-bright: "#38393C"
    surface-container-lowest: "#0D0E11"
    surface-container-low: "#1A1B1F"
    surface-container: "#1E1F23"
    surface-container-high: "#292A2D"
    surface-container-highest: "#343538"
    on-surface: "#E3E2E6"
    surface-variant: "#44474F"
    on-surface-variant: "#C4C6D0"
    outline: "#8E909A"
    outline-variant: "#44474F"
    inverse-surface: "#E3E2E6"
    inverse-on-surface: "#2F3034"
    inverse-primary: "#445F8C"
```

## Typography

Sistem tipografi memadukan **Wix Madefor Display** untuk judul yang tegas dan modern, **Radio Canada Big** untuk teks isi yang sangat terbaca di berbagai ukuran layar, serta **Red Hat Mono** untuk nomor pendaftaran HKI, kode paten, dan data tabular.

```yaml
typography:
  display-lg:
    fontFamily: "Wix Madefor Display"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Wix Madefor Display"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Wix Madefor Display"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Wix Madefor Display"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Wix Madefor Display"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Radio Canada Big"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Radio Canada Big"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Radio Canada Big"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Radio Canada Big"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Radio Canada Big"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Radio Canada Big"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.3px
  mono-md:
    fontFamily: "Red Hat Mono"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** hingga `1240px` di dalam viewport desktop (`1366px`) dengan margin halaman `24px`, serta **Fluid Grid** 1 kolom di viewport mobile (`360px`–`390px`) dengan margin `16px`. Skala spasi berbasis kelipatan `4px` dan `8px`.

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

Hierarki kedalaman dibangun melalui **Tonal Layers** (`surface` → `surface-container-low` → `surface-container-lowest`) dipadukan dengan garis tepi tipis berkonras rendah (`outline-variant`). Kartu interaktif menggunakan bayangan ambient sangat halus saat hover tanpa border tebal.

## Shapes

Sudut membulat sedang menjaga kesan profesional dan ramah: `8px` untuk tombol dan input, `12px` untuk kartu katalog dan panel ringkasan, `16px` untuk modal dan kartu login, serta `9999px` untuk badge status HKI.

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

Transisi berlangsung cepat dan terukur: `150ms` untuk perubahan status hover/fokus pada tombol, tautan navigasi, dan kartu, serta `220ms` untuk pembukaan modal dan drawer menu mobile.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

Bahasa antarmuka menggunakan Bahasa Indonesia baku yang ringkas, jelas, dan informatif sesuai konteks akademik dan hukum kekayaan intelektual.

- **Kapitalisasi:** Title Case untuk judul halaman, nama menu, dan label tombol aksi; Sentence case untuk deskripsi dan pesan status.
- **Terminologi:** Konsisten menggunakan istilah *Paten*, *Hak Cipta*, *Merek*, *Desain Industri*, *Nomor Pendaftaran*, dan *Tanggal Pengajuan*.
- **Label Aksi:** Menggunakan frasa kata kerja yang spesifik, seperti *Jelajahi Katalog Inovasi*, *Tambah Inovasi*, *Simpan Perubahan*, dan *Kembali ke Katalog*.
- **Angka & Tanggal:** Angka metrik dan nomor pendaftaran menggunakan `tabular-nums`; tanggal menggunakan format `12 Agu 2025`.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Modal** → `@components/modal.html` — `modal-standard`, `modal-alert`, `modal-drawer`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
