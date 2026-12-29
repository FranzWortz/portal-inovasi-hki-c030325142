# Prompt Backend — Portal Pusat Inovasi dan HKI (Project 28)

Alat bantu: **OpenCode / Antigravity IDE**  
Stack: **Laravel 13**, **Blade**, **Tailwind CSS**, **Alpine.js**, **MySQL (lokal)**, **PostgreSQL/Supabase (produksi)**

---

## Prompt 1: Implementasi Backend Utama, Blade Views & CRUD `innovations`

Berdasarkan `AGENTS.md`, `docs/PRD.md`, dan referensi tampilan yang sudah selesai di folder `frontend/` serta `design/`:
1. Pindahkan halaman publik dari `frontend/` (`index.html`, `katalog.html`, `detail.html`, `login.html`) menjadi Laravel Blade views yang rapi dengan Tailwind CSS dan Alpine.js.
2. Buat migration, model `Innovation`, dan `InnovationSeeder` (isi 8 data contoh inovasi dengan variasi jenis HKI: `Paten`, `Hak Cipta`, `Merek`, `Desain Industri` dan status HKI: `Draft`, `Diajukan`, `Terdaftar`, `Granted`, `Ditolak`).
3. Buat `DatabaseSeeder` untuk 1 akun admin (email & password untuk testing lokal).
4. Buat controller dan route publik:
   - `GET /` (Beranda lengkap + highlight inovasi terbaru)
   - `GET /katalog` (pencarian judul/inventor, filter `ip_type` & `status`)
   - `GET /katalog/{slug}` (Detail Inovasi)
5. Buat autentikasi login/logout admin sederhana (middleware `auth`), halaman `/admin/dashboard` (statistik jumlah inovasi per status HKI), dan CRUD penuh `/admin/innovations` (Create, Read, Update, Delete + ubah status HKI).
6. Jangan ubah atau commit file `.env`.

---

## Prompt 2: Pelengkap Modul Konten Portal (`news`, `announcements`, `facilities`)

Berdasarkan `docs/PRD.md`, lengkapi modul konten portal agar seluruh kriteria selesai terpenuhi:

1. Buat migration, model, dan seeder (minimal 3–4 data contoh untuk masing-masing tabel):
   - `news` (`id`, `title`, `slug` unik, `content`, `image_path` opsional/URL gambar, `published_at`, `timestamps`)
   - `announcements` (`id`, `title`, `content`, `published_at`, `timestamps`)
   - `facilities` (`id`, `name`, `description`, `image_path` opsional/URL gambar, `timestamps`)
   Pastikan tetap kompatibel dengan MySQL (lokal) dan PostgreSQL/Supabase (produksi). Panggil seedernya dari `DatabaseSeeder`.

2. Integrasikan ke Halaman Publik:
   - Ubah section Berita & Pengumuman serta Fasilitas di Beranda (`GET /`) agar menampilkan data dinamis dari database, bukan lagi statis.
   - Sambutan, visi-misi, dan program studi tetap statis di Blade sesuai PRD.

3. Buat CRUD Admin (wajib middleware `auth`, dengan desain Tailwind CSS yang seragam dengan `/admin/innovations`):
   - `/admin/news` (Create, Read, Update, Delete; slug otomatis dari judul; `image_path` berupa input URL gambar agar kompatibel dengan Vercel)
   - `/admin/announcements` (Create, Read, Update, Delete)
   - `/admin/facilities` (Create, Read, Update, Delete; `image_path` berupa input URL gambar)
   - Tambahkan tautan navigasi Berita, Pengumuman, dan Fasilitas di sidebar Admin serta ringkasan jumlah datanya di `/admin/dashboard` jika relevan.

4. Jangan ubah atau commit file `.env`.
