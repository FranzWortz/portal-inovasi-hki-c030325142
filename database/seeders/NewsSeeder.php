<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'slug' => 'klinik-penulisan-deskripsi-paten-untuk-dosen-peneliti',
                'title' => 'Klinik Penulisan Deskripsi Paten untuk Dosen Peneliti',
                'content' => "Sentra HKI menyelenggarakan klinik penulisan deskripsi paten bagi dosen peneliti. Kegiatan ini menghadirkan konsultan DJKI untuk mendampingi penyusunan klaim paten sederhana dan paten biasa.\n\nPeserta dibimbing menyiapkan draft spesifikasi, gambar, dan strategi klaim agar permohonan lebih siap diajukan.",
                'image_path' => 'images/news_patent_workshop.jpg',
                'published_at' => '2025-05-12 08:00:00',
            ],
            [
                'slug' => 'demo-day-inkubator-bisnis-teknologi-2025',
                'title' => 'Demo Day Inkubator Bisnis Teknologi 2025',
                'content' => "Sebanyak 14 tim startup binaan kampus mempresentasikan purwarupa produk di hadapan mitra industri dan investor pada ajang Demo Day Inkubator Bisnis Teknologi 2025.\n\nAcara ini menjadi ruang temu antara inovator kampus dan pelaku industri untuk mendorong hilirisasi riset.",
                'image_path' => 'images/news_incubator_demo.jpg',
                'published_at' => '2025-05-04 09:00:00',
            ],
            [
                'slug' => 'pendampingan-pendaftaran-hak-cipta-perangkat-lunak',
                'title' => 'Pendampingan Pendaftaran Hak Cipta Perangkat Lunak',
                'content' => "Sentra HKI membuka sesi pendampingan pendaftaran hak cipta bagi dosen dan mahasiswa yang memiliki karya perangkat lunak, modul ajar digital, maupun multimedia.\n\nPendampingan mencakup penyiapan dokumen, unggah berkas, dan pemantauan status permohonan.",
                'image_path' => 'images/hero_innovation_lab.jpg',
                'published_at' => '2025-04-20 10:00:00',
            ],
        ];

        foreach ($items as $item) {
            News::query()->updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
