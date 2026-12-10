<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Education;

class EducationSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'icon' => '🌱',
                'title' => 'Mengenal Stunting',
                'description' => 'Memahami pengertian stunting, ciri-ciri, dan kaitannya dengan pertumbuhan anak.',
                'content' => 'Stunting merupakan kondisi gangguan pertumbuhan dan perkembangan anak akibat kekurangan gizi kronis dan infeksi berulang. Kondisi ini ditandai dengan panjang atau tinggi badan anak yang berada di bawah standar pertumbuhan menurut umurnya. Stunting juga dapat didefinisikan sebagai kondisi ketika nilai panjang atau tinggi badan anak menurut usia berada lebih dari dua standar deviasi (SD) di bawah median standar pertumbuhan anak yang ditetapkan oleh World Health Organization (WHO). Kondisi ini menunjukkan adanya gangguan pertumbuhan yang dapat memengaruhi perkembangan anak. Berdasarkan standar WHO, anak dengan nilai tinggi badan menurut usia (TB/U) di bawah −2 SD dikategorikan mengalami stunting, sedangkan anak dengan nilai di bawah −3 SD dikategorikan mengalami stunting berat.',
            ],
            [
                'icon' => '🔎',
                'title' => 'Penyebab Stunting',
                'description' => 'Ketahui berbagai faktor yang dapat memengaruhi pertumbuhan anak.',
                'content' => 'Penyebab stunting, berdasarkan kerangka konseptual yang dikemukakan oleh World Health Organization (WHO), merupakan permasalahan kompleks yang dipengaruhi oleh berbagai faktor, seperti kondisi rumah tangga, pemberian MPASI yang tidak adekuat, ASI yang tidak eksklusif, penyakit menular, kondisi ekonomi, tingkat pendidikan, akses terhadap layanan kesehatan, pengaruh sosial dan budaya, sanitasi, serta kualitas air.

Pertumbuhan dan perkembangan bayi juga dipengaruhi oleh kondisi gizi ibu sejak masa kehamilan hingga menyusui. WHO merekomendasikan pemberian ASI eksklusif selama enam bulan pertama, kemudian dilanjutkan hingga usia dua tahun atau lebih dengan disertai pemberian MPASI sejak usia enam bulan. Hal ini karena kebutuhan energi dan nutrisi anak meningkat seiring bertambahnya usia sehingga memerlukan asupan tambahan untuk mendukung pertumbuhannya.

Selain itu, gizi ibu yang kurang baik selama kehamilan dapat menghambat perkembangan janin dan meningkatkan risiko stunting. Pemberian MPASI yang tidak adekuat, penggunaan air yang terkontaminasi, serta penyimpanan makanan yang tidak higienis juga dapat meningkatkan risiko infeksi pada anak. Buruknya sanitasi lingkungan dapat menyebabkan paparan patogen yang mengganggu keseimbangan mikrobiota usus. Sementara itu, rendahnya pendapatan keluarga dapat membatasi pemenuhan kebutuhan pangan bergizi dan akses terhadap layanan kesehatan.',
            ],
            [
                'icon' => '🧠',
                'title' => 'Dampak Stunting',
                'description' => 'Pelajari pengaruh stunting terhadap pertumbuhan dan perkembangan anak.',
                'content' => 'Stunting dapat menyebabkan gangguan pertumbuhan fisik karena kekurangan nutrisi, terutama protein dan mikronutrien seperti kalsium, zat besi, dan seng. Kondisi ini menghambat produksi hormon IGF-1 yang berperan dalam pertumbuhan tulang dan otot, sehingga tinggi dan berat badan anak tidak berkembang secara optimal. Selain itu, stunting juga dapat meningkatkan risiko obesitas dan penyakit kardiovaskular ketika dewasa.

Stunting juga berdampak pada perkembangan otak dan kemampuan kognitif anak. Kekurangan protein, zat besi, vitamin, dan mineral dapat menghambat pembentukan jaringan saraf, sinaps, serta mielin. Akibatnya, anak dapat mengalami penurunan kemampuan berpikir, bahasa, dan perkembangan motorik. Selain itu, stunting berkaitan dengan disbiosis atau ketidakseimbangan mikrobiota usus yang dapat menyebabkan peradangan, infeksi, dan gangguan penyerapan nutrisi.

Dampak lainnya adalah gangguan hormon dan metabolisme tubuh, seperti hipotiroidisme akibat kekurangan yodium, peningkatan risiko diabetes tipe 2 akibat gangguan produksi insulin, serta anemia akibat kekurangan zat besi. Berbagai gangguan tersebut dapat memengaruhi pertumbuhan, perkembangan otak, dan kesehatan anak hingga dewasa.',
            ],
            [
                'icon' => '🥗',
                'title' => 'Pencegahan Stunting',
                'description' => 'Pelajari langkah-langkah untuk mendukung pertumbuhan anak.',
                'content' => 'Pencegahan stunting dapat dilakukan dengan memenuhi kebutuhan nutrisi ibu selama kehamilan melalui pemeriksaan rutin dan pemberian suplemen. Setelah bayi lahir, pemberian ASI eksklusif selama enam bulan, MPASI bergizi, serta penerapan sanitasi dan kebersihan yang baik sangat penting untuk mendukung pertumbuhan anak.

Penanganan stunting dilakukan melalui pemberian suplemen multivitamin, mineral, protein, probiotik, dan zat besi untuk memperbaiki status gizi serta mengatasi gangguan pertumbuhan, pencernaan, dan anemia. Selain itu, pemeriksaan kesehatan, imunisasi, pemantauan pertumbuhan, dan pendidikan anak usia dini juga diperlukan.

Pencegahan stunting membutuhkan kerja sama berbagai sektor, seperti kesehatan, pendidikan, pertanian, dan perlindungan sosial. Pemerintah juga perlu menyediakan kebijakan serta program pendukung yang disertai pemantauan dan evaluasi secara berkala agar upaya pencegahan berjalan efektif.',
            ],
            [
                'icon' => '🍎',
                'title' => 'Gizi Seimbang',
                'description' => 'Kenali pentingnya makanan bergizi untuk tumbuh kembang anak.',
                'content' => 'Gizi seimbang merupakan pemenuhan kebutuhan nutrisi tubuh melalui konsumsi makanan yang beragam dengan jenis dan jumlah zat gizi yang sesuai kebutuhan. Nutrisi seperti karbohidrat, protein, lemak, vitamin, dan mineral berperan penting dalam mendukung pertumbuhan dan perkembangan anak. Berdasarkan jurnal Gizi Seimbang pada Ibu Hamil oleh Fara dkk., pemenuhan gizi sejak masa kehamilan sangat penting untuk menjaga kesehatan ibu dan janin serta mencegah masalah gizi seperti anemia, Kurang Energi Kronis (KEK), dan stunting. Oleh karena itu, pemenuhan gizi perlu diperhatikan sejak masa kehamilan hingga anak memasuki masa pertumbuhan.

Penerapan gizi seimbang dapat dilakukan dengan mengonsumsi makanan yang beragam, seperti nasi, kentang, atau jagung sebagai sumber karbohidrat, serta lauk-pauk, sayuran, dan buah-buahan sebagai sumber protein, vitamin, dan mineral. Selain itu, kebutuhan zat besi, kalsium, dan asam folat juga perlu dipenuhi melalui makanan seperti hati ayam, daging, telur, dan sayuran hijau. Gunakan garam beryodium, batasi konsumsi lemak, serta cukupi kebutuhan air putih. Pada bayi, pemenuhan nutrisi dilakukan melalui pemberian ASI eksklusif selama enam bulan dan dilanjutkan dengan pemberian MPASI bergizi. Kebiasaan sarapan, menjaga kebersihan makanan, membaca label makanan kemasan, melakukan aktivitas fisik, serta menghindari minuman beralkohol juga merupakan bagian dari penerapan pola hidup sehat.

Pemenuhan gizi seimbang merupakan salah satu upaya penting dalam mencegah stunting dan mendukung tumbuh kembang anak secara optimal. Penelitian Supariasa dkk. (2024) menunjukkan bahwa edukasi gizi seimbang dan pemberian makanan tambahan dapat membantu meningkatkan asupan energi, protein, dan seng, serta memperbaiki berat dan tinggi badan anak stunting. Oleh karena itu, orang tua perlu memiliki pemahaman mengenai kebutuhan nutrisi anak dan memastikan kecukupan asupan gizinya sejak dini. Selain memberikan makanan bergizi, pemantauan pertumbuhan dan perkembangan anak secara rutin juga perlu dilakukan agar potensi masalah gizi dapat diketahui dan ditangani lebih awal.',
            ],
            [
                'icon' => '📏',
                'title' => 'Pemantauan Pertumbuhan',
                'description' => 'Ketahui pentingnya mengukur berat dan tinggi badan anak secara berkala.',
                'content' => 'Pemantauan pertumbuhan dilakukan dengan mengukur berat badan dan panjang atau tinggi badan anak secara berkala. Hasil pengukuran dapat dibandingkan dengan standar pertumbuhan untuk membantu mendeteksi masalah pertumbuhan lebih awal.',
            ],
        ];

        foreach ($articles as $article) {
            Education::updateOrCreate(
                ['title' => $article['title']],
                array_merge($article, ['is_active' => true])
            );
        }
    }
}
