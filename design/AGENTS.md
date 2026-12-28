# AGENTS.md — Portal Pusat Inovasi dan HKI (Project 28)

## Identitas Proyek
- Nama: Portal Pusat Inovasi dan HKI
- Pengembang: Muhammad Adib Solhy (C030325142)
- Modul Khusus: Katalog Inovasi dan Status HKI (`innovations`)

## Stack Teknologi Wajib
- Backend: Laravel 13
- Frontend: Blade, Tailwind CSS, Alpine.js
- Database: MySQL (lokal), PostgreSQL di Supabase (produksi)
- Deployment: Vercel

## Aturan Coding & Desain
1. Gunakan Blade component dan Tailwind CSS yang rapi dan konsisten.
2. Gunakan Alpine.js untuk interaksi ringan (filter cepat, pencarian, dropdown menu mobile).
3. Pastikan seluruh halaman responsif tanpa horizontal scroll pada lebar **360px (mobile)** dan **1366px (desktop)**.
4. Modul wajib halaman publik: Hero, Sambutan, Berita, Pengumuman, Visi-Misi, Program Studi, Fasilitas, Footer, serta **Katalog Inovasi & Status HKI**.
5. Modul wajib halaman admin: Login dan CRUD penuh untuk tabel `innovations` (judul, slug, inventor, jenis HKI, nomor pendaftaran, status HKI, tanggal pengajuan, ringkasan, gambar).

## Aturan Keamanan & Git
- DILARANG mengunggah file `.env`, API key, token, atau password ke GitHub.
- Pastikan `.env` selalu tercantum di `.gitignore`.
- Gunakan `.env.example` dengan nilai placeholder tanpa kredensial asli.
