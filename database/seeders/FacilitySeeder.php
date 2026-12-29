<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Sentra HKI',
                'description' => 'Layanan penelusuran paten, konsultasi drafting klaim, serta pengajuan dokumen HKI ke DJKI dengan pendampingan tenaga berpengalaman.',
                'image_path' => 'images/news_patent_workshop.jpg',
            ],
            [
                'name' => 'Inkubator Bisnis',
                'description' => 'Ruang kerja kolaboratif, mentoring model bisnis, dan akses pendanaan awal bagi tenant startup berbasis riset kampus.',
                'image_path' => 'images/news_incubator_demo.jpg',
            ],
            [
                'name' => 'Ruang Riset Terpadu',
                'description' => 'Laboratorium purwarupa cepat, fabrikasi digital, dan pengujian produk lintas disiplin ilmu untuk mendukung hilirisasi inovasi.',
                'image_path' => 'images/hero_innovation_lab.jpg',
            ],
        ];

        foreach ($items as $item) {
            Facility::query()->updateOrCreate(['name' => $item['name']], $item);
        }
    }
}
