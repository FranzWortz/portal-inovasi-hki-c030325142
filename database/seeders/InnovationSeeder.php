<?php

namespace Database\Seeders;

use App\Models\Innovation;
use Illuminate\Database\Seeder;

class InnovationSeeder extends Seeder
{
    /**
     * Seed 8 sample innovations covering all IP types and HKI statuses.
     */
    public function run(): void
    {
        $innovations = [
            [
                'slug' => 'bioplastik-berbasis-limbah-kulit-singkong',
                'title' => 'Bioplastik Berbasis Limbah Kulit Singkong dengan Penguat Selulosa Alam',
                'inventor' => 'Dr. Eng. Ratna Sari Dewi, M.T., Ir. Wahyu Nugroho, M.Sc.',
                'ip_type' => 'Paten',
                'registration_number' => 'P00202401829',
                'status' => 'Granted',
                'submission_date' => '2024-03-14',
                'summary' => "Inovasi ini mengembangkan formula lembaran bioplastik ramah lingkungan yang memanfaatkan pati dari limbah kulit singkong industri tapioka, diperkuat dengan mikroselulosa serat alam untuk meningkatkan ketahanan tarik dan daya tahan terhadap kelembapan.\n\nPada uji degradasi tanah, kemasan bioplastik ini mampu terurai secara biologis dalam waktu 28 hingga 35 hari tanpa meninggalkan residu mikroplastik. Proses produksinya dirancang kompatibel dengan mesin ekstrusi film konvensional sehingga siap diadopsi oleh mitra industri kemasan pangan dan ritel.",
                'image_path' => 'images/inno_bioplastic.jpg',
            ],
            [
                'slug' => 'sensor-iot-pemantau-kualitas-air-tambak',
                'title' => 'Sensor IoT Pemantau Kualitas Air Tambak',
                'inventor' => 'Ir. Bagus Pratama, M.Kom.',
                'ip_type' => 'Hak Cipta',
                'registration_number' => 'EC00202509312',
                'status' => 'Terdaftar',
                'submission_date' => '2025-01-08',
                'summary' => "Sistem perangkat lunak ini mengintegrasikan sensor suhu, pH, oksigen terlarut, dan salinitas ke dalam satu dashboard pemantauan berbasis web yang dapat diakses dari perangkat seluler.\n\nAlgoritma peringatan dini mengidentifikasi perubahan kualitas air yang berpotensi memicu stres pada komoditas budidaya, sehingga petambak dapat mengambil tindakan penanganan lebih cepat dan mengurangi risiko kerugian panen.",
                'image_path' => 'images/inno_water_iot.jpg',
            ],
            [
                'slug' => 'pengering-hasil-tani-tenaga-surya-otomatis',
                'title' => 'Pengering Hasil Tani Tenaga Surya Otomatis',
                'inventor' => 'Dr. Arif Hidayatullah, S.T., M.T.',
                'ip_type' => 'Desain Industri',
                'registration_number' => 'A00202500471',
                'status' => 'Diajukan',
                'submission_date' => '2025-02-19',
                'summary' => "Desain industri ini menampilkan modul pengering berbentuk lemari lipat dengan panel surya terintegrasi dan sistem ventilasi otomatis yang menyesuaikan kelembapan ruang pengeringan.\n\nKonstruksinya memungkinkan petani kecil memindahkan dan merakit unit tanpa peralatan khusus, sekaligus menjaga kualitas produk olahan dari paparan debu dan hujan.",
                'image_path' => 'images/inno_solar_dryer.jpg',
            ],
            [
                'slug' => 'batikcraft-ai-generator-motif-nusantara',
                'title' => 'BatikCraft AI — Generator Motif Nusantara',
                'inventor' => 'Citra Maharani, S.Sn., M.Ds.',
                'ip_type' => 'Merek',
                'registration_number' => 'DID202405519',
                'status' => 'Granted',
                'submission_date' => '2024-11-22',
                'summary' => "BatikCraft AI merupakan merek dagang untuk layanan generator motif batik yang memadukan referensi motif tradisional dengan teknologi pembelajaran mesin, ditujukan bagi perajin dan desainer tekstil.\n\nPlatform ini menyediakan pustaka pola yang dapat dimodifikasi sesuai identitas lokal tanpa menghilangkan nilai kearifan budaya, serta mendukung ekspor berkas siap cetak untuk produksi kain.",
                'image_path' => 'images/inno_ai_batik.jpg',
            ],
            [
                'slug' => 'katalis-mikroalga-penangkap-karbon-industri',
                'title' => 'Katalis Mikroalga Penangkap Karbon Industri',
                'inventor' => 'Dr. Dimas Tri Wijaya, M.Si.',
                'ip_type' => 'Paten',
                'registration_number' => 'DRAFT-2025-014',
                'status' => 'Draft',
                'submission_date' => '2025-04-02',
                'summary' => "Penelitian ini merancang katalis hayati berbasis kultur mikroalga yang mampu meningkatkan laju penangkapan karbon dioksida pada limbah gas buang bersuhu sedang.\n\nDokumen permohonan paten sedang dalam tahap penyusunan klaim bersama Sentra HKI sebelum diajukan secara resmi ke Direktorat Jenderal Kekayaan Intelektual.",
                'image_path' => 'images/hero_innovation_lab.jpg',
            ],
            [
                'slug' => 'merek-dagang-kelorvita-probiotik',
                'title' => 'Merek Dagang KelorVita Probiotik',
                'inventor' => 'Dr. Lestari Handayani, S.Si., M.Kes.',
                'ip_type' => 'Merek',
                'registration_number' => 'JID202401102',
                'status' => 'Ditolak',
                'submission_date' => '2024-08-17',
                'summary' => "Pengajuan merek dagang KelorVita ditujukan untuk melindungi identitas produk minuman fungsional berbasis ekstrak daun kelor dan kultur probiotik hasil riset fakultas.\n\nBerdasarkan pemeriksaan DJKI, permohonan ditolak karena terdapat kesamaan bunyi dengan merek terdaftar sebelumnya. Tim peneliti sedang menyiapkan alternatif nama dan pengajuan ulang.",
                'image_path' => 'images/news_patent_workshop.jpg',
            ],
            [
                'slug' => 'sistem-pakar-diagnosa-penyakit-tanaman-kopi',
                'title' => 'Sistem Pakar Diagnosa Penyakit Tanaman Kopi',
                'inventor' => 'Ahmad Fauzan, S.Kom., M.T., Dr. Sri Wahyuni, M.Si.',
                'ip_type' => 'Hak Cipta',
                'registration_number' => 'EC00202504105',
                'status' => 'Diajukan',
                'submission_date' => '2025-03-11',
                'summary' => "Aplikasi ini menganalisis citra daun kopi yang diunggah petani untuk mengidentifikasi gejala karat daun, bercak daun, dan penyakit lainnya dengan panduan penanganan yang mudah dipahami.\n\nPermohonan pendaftaran hak cipta atas kode sumber dan antarmuka aplikasi telah dikirim dan saat ini dalam proses pemeriksaan administratif.",
                'image_path' => 'images/news_incubator_demo.jpg',
            ],
            [
                'slug' => 'modul-kemasan-lipat-ramah-lingkungan',
                'title' => 'Modul Kemasan Lipat Ramah Lingkungan untuk UMKM',
                'inventor' => 'Rizky Aditya Pratama, S.Ds., M.Ds.',
                'ip_type' => 'Desain Industri',
                'registration_number' => 'A00202400883',
                'status' => 'Terdaftar',
                'submission_date' => '2024-09-26',
                'summary' => "Desain kemasan ini memanfaatkan mekanisme lipat interlock tanpa perekat, sehingga ramah lingkungan dan menekan biaya produksi bagi pelaku usaha mikro.\n\nBentuknya dapat disesuaikan untuk kemasan makanan ringan, kerajinan, dan produk kosmetik dengan tetap menjaga kekuatan struktur saat pengiriman.",
                'image_path' => 'images/inno_solar_dryer.jpg',
            ],
        ];

        foreach ($innovations as $innovation) {
            Innovation::query()->updateOrCreate(
                ['slug' => $innovation['slug']],
                $innovation,
            );
        }
    }
}
