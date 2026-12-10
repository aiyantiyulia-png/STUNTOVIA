<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GrowthRecommendation;

class GrowthRecommendationSeeder extends Seeder
{
    public function run(): void
    {
        $recommendations = [

            // 1. SANGAT PENDEK
            [
                'category_key' => 'very_short',
                'title' => 'Konsultasi dengan Tenaga Kesehatan',
                'description' => 'Hasil PB/U atau TB/U menunjukkan nilai di bawah -3 SD. Kondisi ini memerlukan penilaian lebih lanjut oleh tenaga kesehatan.',
                'action' => 'Kunjungi Puskesmas atau fasilitas kesehatan untuk pemeriksaan pertumbuhan dan penilaian kondisi anak.',
                'sort_order' => 1,
            ],
            [
                'category_key' => 'very_short',
                'title' => 'Perhatikan Asupan Nutrisi',
                'description' => 'Kecukupan asupan makanan berperan penting dalam mendukung pertumbuhan anak.',
                'action' => 'Berikan makanan beragam dan bergizi sesuai usia, kebutuhan, serta kemampuan makan anak. Konsultasikan kebutuhan khusus dengan tenaga kesehatan.',
                'sort_order' => 2,
            ],
            [
                'category_key' => 'very_short',
                'title' => 'Pemantauan Pertumbuhan Berkala',
                'description' => 'Perkembangan panjang atau tinggi badan perlu dipantau untuk mengetahui perubahan pertumbuhan anak.',
                'action' => 'Lakukan pengukuran berkala di Posyandu atau fasilitas kesehatan dan catat hasilnya.',
                'sort_order' => 3,
            ],

            // 2. PENDEK
            [
                'category_key' => 'short',
                'title' => 'Evaluasi Pertumbuhan Anak',
                'description' => 'Hasil PB/U atau TB/U berada di bawah -2 SD. Pertumbuhan anak perlu mendapat perhatian dan evaluasi lebih lanjut.',
                'action' => 'Konsultasikan hasil pengukuran kepada tenaga kesehatan untuk mengetahui kondisi dan faktor yang memengaruhi pertumbuhan.',
                'sort_order' => 1,
            ],
            [
                'category_key' => 'short',
                'title' => 'Tingkatkan Keberagaman Makanan',
                'description' => 'Pola makan yang beragam membantu memenuhi kebutuhan zat gizi untuk pertumbuhan.',
                'action' => 'Sediakan makanan sesuai usia dengan kombinasi sumber karbohidrat, protein hewani atau nabati, sayuran, dan buah.',
                'sort_order' => 2,
            ],
            [
                'category_key' => 'short',
                'title' => 'Pantau Perkembangan Tinggi Badan',
                'description' => 'Pemantauan secara berkala membantu mengetahui perkembangan pertumbuhan anak.',
                'action' => 'Catat hasil pengukuran panjang atau tinggi badan pada setiap pemeriksaan berikutnya.',
                'sort_order' => 3,
            ],

            // 3. NORMAL
            [
                'category_key' => 'normal',
                'title' => 'Pertahankan Pola Makan Seimbang',
                'description' => 'Hasil PB/U atau TB/U berada dalam rentang -2 hingga +3 SD.',
                'action' => 'Pertahankan pemberian makanan beragam dan bergizi sesuai kebutuhan serta tahapan usia anak.',
                'sort_order' => 1,
            ],
            [
                'category_key' => 'normal',
                'title' => 'Lanjutkan Pemantauan Pertumbuhan',
                'description' => 'Pertumbuhan tetap perlu dipantau meskipun hasil pengukuran berada dalam rentang normal.',
                'action' => 'Lakukan pengukuran panjang atau tinggi badan secara berkala di Posyandu atau fasilitas kesehatan.',
                'sort_order' => 2,
            ],
            [
                'category_key' => 'normal',
                'title' => 'Terapkan Kebiasaan Hidup Sehat',
                'description' => 'Kebersihan lingkungan dan kebiasaan hidup sehat turut mendukung kesehatan anak.',
                'action' => 'Biasakan mencuci tangan, menjaga kebersihan makanan dan lingkungan, serta memenuhi kebutuhan istirahat anak.',
                'sort_order' => 3,
            ],

            // 4. TINGGI
            [
                'category_key' => 'tall',
                'title' => 'Pertahankan Kebiasaan Sehat',
                'description' => 'Hasil PB/U atau TB/U berada di atas +3 hingga +6 SD. Nilai ini menunjukkan tinggi badan menurut umur berada di atas rentang standar.',
                'action' => 'Pertahankan pemberian makanan seimbang dan kebiasaan hidup sehat sesuai kebutuhan anak.',
                'sort_order' => 1,
            ],
            [
                'category_key' => 'tall',
                'title' => 'Pastikan Ketepatan Pengukuran',
                'description' => 'Hasil pengukuran yang tinggi perlu dipastikan kembali agar tidak terjadi kesalahan pencatatan atau pengukuran.',
                'action' => 'Periksa kembali tanggal lahir, umur, jenis kelamin, serta cara pengukuran panjang atau tinggi badan.',
                'sort_order' => 2,
            ],
            [
                'category_key' => 'tall',
                'title' => 'Pantau Pola Pertumbuhan',
                'description' => 'Pola pertumbuhan dari waktu ke waktu memberikan informasi lebih lengkap dibandingkan satu hasil pemeriksaan.',
                'action' => 'Bandingkan hasil pemeriksaan secara berkala dan konsultasikan apabila pertumbuhan terlihat tidak proporsional atau menimbulkan kekhawatiran.',
                'sort_order' => 3,
            ],

            // 5. PERLU VERIFIKASI
            [
                'category_key' => 'verify',
                'title' => 'Periksa Kembali Data Anak',
                'description' => 'Nilai Z-score berada di luar batas flag WHO, yaitu di bawah -6 SD atau di atas +6 SD. Hasil ekstrem perlu diperiksa kembali.',
                'action' => 'Pastikan tanggal lahir, tanggal pemeriksaan, jenis kelamin, dan data pengukuran telah dimasukkan dengan benar.',
                'sort_order' => 1,
            ],
            [
                'category_key' => 'verify',
                'title' => 'Lakukan Pengukuran Ulang',
                'description' => 'Kesalahan posisi pengukuran, penggunaan alat, atau pencatatan dapat memengaruhi hasil Z-score.',
                'action' => 'Ulangi pengukuran menggunakan alat yang sesuai dan prosedur yang benar, sebaiknya dengan bantuan tenaga kesehatan.',
                'sort_order' => 2,
            ],
            [
                'category_key' => 'verify',
                'title' => 'Konsultasikan Hasil kepada Tenaga Kesehatan',
                'description' => 'Nilai yang sangat ekstrem tidak boleh langsung dianggap sebagai kondisi pertumbuhan yang sudah terkonfirmasi.',
                'action' => 'Mintalah tenaga kesehatan memeriksa kembali hasil pengukuran dan melakukan penilaian pertumbuhan lebih lanjut.',
                'sort_order' => 3,
            ],
        ];

        foreach ($recommendations as $item) {

            GrowthRecommendation::firstOrCreate(
                [
                    'category_key' => $item['category_key'],
                    'title' => $item['title'],
                ],
                [
                    'description' => $item['description'],
                    'action' => $item['action'],
                    'is_active' => true,
                    'sort_order' => $item['sort_order'],
                ]
            );
        }

        $this->command->info(
            'Berhasil menyiapkan 15 rekomendasi pertumbuhan STUNTOVIA.'
        );
    }
}
