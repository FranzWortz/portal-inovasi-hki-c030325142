<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Pembukaan Insentif Pendaftaran Paten & Hak Cipta Gelombang II',
                'content' => 'Pendaftaran insentif pembiayaan pendaftaran paten dan hak cipta gelombang II dibuka hingga 30 Juni 2025. Silakan ajukan berkas melalui Sentra HKI.',
                'published_at' => '2025-05-15 08:00:00',
            ],
            [
                'title' => 'Sosialisasi Skema Lisensi & Komersialisasi Produk Riset',
                'content' => 'Akan diselenggarakan sosialisasi skema lisensi dan komersialisasi produk riset bagi dosen dan inventor pada 22 Mei 2025 di Aula LPPM.',
                'published_at' => '2025-05-10 08:00:00',
            ],
            [
                'title' => 'Jadwal Layanan Konsultasi HKI Bulan Juni 2025',
                'content' => 'Layanan konsultasi HKI tatap muka tersedia setiap Selasa dan Kamis pukul 09.00-15.00 WIB selama bulan Juni 2025.',
                'published_at' => '2025-05-01 08:00:00',
            ],
        ];

        foreach ($items as $item) {
            Announcement::query()->updateOrCreate(
                ['title' => $item['title'], 'published_at' => $item['published_at']],
                $item
            );
        }
    }
}
