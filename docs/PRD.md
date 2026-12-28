# PRD — Portal Pusat Inovasi dan HKI

## 1. Ringkasan Proyek
- **Nama Sistem:** Portal Pusat Inovasi dan Hak Kekayaan Intelektual (HKI)
- **Nomor Project:** 28 (Muhammad Adib Solhy — C030325142)
- **Tujuan:** Membangun portal web institusi untuk menampilkan informasi resmi pusat inovasi sekaligus menyediakan **Katalog Inovasi dan Status HKI** yang dapat dicari dan difilter oleh publik serta dikelola oleh admin.

## 2. Stack Teknologi Wajib
- **Backend:** Laravel 13
- **Frontend:** Blade, Tailwind CSS, Alpine.js
- **Database:** MySQL (lokal), PostgreSQL di Supabase (produksi)
- **Deployment:** Vercel
- **Alat Bantu:** Google Stitch, Antigravity IDE, OpenCode

## 3. Fitur Publik (Tanpa Login)
### A. Fitur Dasar Portal
- **Hero Section** (judul, ringkasan, tombol ke Katalog Inovasi)
- **Sambutan Pimpinan**
- **Berita & Pengumuman**
- **Visi & Misi**
- **Program Studi / Unit Terkait**
- **Fasilitas** (sentra HKI, inkubator, ruang riset)
- **Footer** (kontak, alamat, tautan penting)

### B. Modul Khusus: Katalog Inovasi & Status HKI
- Daftar inovasi dengan informasi: judul, inventor, jenis HKI, nomor pendaftaran, status HKI (badge warna), dan tanggal pengajuan.
- **Pencarian** berdasarkan judul inovasi / nama inventor.
- **Filter** berdasarkan status HKI (*Draft*, *Diajukan*, *Terdaftar*, *Granted*, *Ditolak*) dan jenis HKI (*Paten*, *Hak Cipta*, *Merek*, *Desain Industri*).
- **Halaman Detail Inovasi** menampilkan ringkasan, foto/thumbnail, status HKI saat ini, dan tanggal pengajuan.
- Arti status: **Draft** (belum diajukan), **Diajukan** (permohonan dikirim), **Terdaftar** (permohonan sudah tercatat), **Granted** (HKI diberikan), **Ditolak** (permohonan tidak diterima).

## 4. Fitur Admin (Wajib Login)
- Autentikasi login/logout admin.
- Dashboard ringkasan jumlah inovasi per status HKI.
- **CRUD `innovations`** (Tambah, Lihat, Edit, Hapus data inovasi & ubah status HKI).
- CRUD konten portal (berita, pengumuman, fasilitas).

## 5. Hak Akses
| Peran | Akses |
| :--- | :--- |
| Publik (Guest) | Melihat seluruh halaman portal, mencari & memfilter katalog inovasi, melihat detail inovasi |
| Admin | Seluruh akses publik + login ke dashboard & CRUD penuh data `innovations` dan konten portal |

## 6. Struktur Data Utama (`innovations`)
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | BIGINT (PK) | Primary key |
| `title` | VARCHAR(200) | Judul inovasi |
| `slug` | VARCHAR(220) | URL ramah SEO (unik) |
| `inventor` | VARCHAR(150) | Nama peneliti / inventor |
| `ip_type` | ENUM / VARCHAR | Paten, Hak Cipta, Merek, Desain Industri |
| `registration_number` | VARCHAR(100) | Nomor permohonan/sertifikat HKI (boleh kosong) |
| `status` | ENUM / VARCHAR | Draft, Diajukan, Terdaftar, Granted, Ditolak |
| `submission_date` | DATE | Tanggal pengajuan HKI (boleh kosong) |
| `summary` | TEXT | Deskripsi singkat inovasi |
| `image_path` | VARCHAR(255) | Path gambar inovasi (opsional) |
| `created_at` / `updated_at` | TIMESTAMP | Waktu buat dan ubah |

### Data konten portal
| Tabel | Kolom |
| :--- | :--- |
| `users` | id, name, email (unik), password (hash) |
| `news` | id, title, slug (unik), content, image_path (opsional), published_at |
| `announcements` | id, title, content, published_at |
| `facilities` | id, name, description, image_path (opsional) |

Sambutan, visi-misi, dan program studi berupa konten statis di Blade.

**Catatan gambar:** penyimpanan file di Vercel tidak permanen, sehingga `image_path` diisi URL gambar.

## 7. Kriteria Selesai
- Semua fitur dasar portal dan modul khusus **Katalog Inovasi & Status HKI** berjalan baik.
- CRUD admin untuk `innovations`, `news`, `announcements`, dan `facilities` berfungsi tanpa error.
- Pencarian, filter jenis, dan filter status menampilkan hasil yang sesuai.
- Halaman admin tidak bisa dibuka tanpa login.
- Tampilan rapi dan responsif pada lebar **360px (mobile)** dan **1366px (desktop)**.
- Kode tersimpan di GitHub **tanpa `.env`, API key, atau password**.
- Aplikasi berhasil online di Vercel + Supabase dan dapat diakses publik tanpa login.
