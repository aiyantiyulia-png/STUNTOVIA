<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class LmsStandardSeeder extends Seeder
{
    public function run(): void
    {
        $file = database_path('seeders/data/lms_reference.csv');

        // Pastikan file CSV tersedia
        if (!file_exists($file)) {
            throw new RuntimeException(
                'File lms_reference.csv tidak ditemukan!'
            );
        }

        $handle = fopen($file, 'r');

        if ($handle === false) {
            throw new RuntimeException(
                'File CSV gagal dibuka!'
            );
        }

        // Baca header CSV
        $headers = fgetcsv($handle);

        if (!$headers) {
            fclose($handle);
            throw new RuntimeException('Header CSV tidak ditemukan!');
        }

        $headers = array_map(function ($header) {
            return trim(str_replace("\xEF\xBB\xBF", '', $header));
        }, $headers);

        $required = [
            'gender',
            'day',
            'l_value',
            'm_value',
            's_value',
        ];

        if ($headers !== $required) {
            fclose($handle);
            throw new RuntimeException(
                'Kolom CSV tidak sesuai dengan struktur LMS!'
            );
        }

        $batch = [];
        $total = 0;
        $now = now();

        while (($values = fgetcsv($handle)) !== false) {

            if (count($values) !== count($headers)) {
                fclose($handle);
                throw new RuntimeException(
                    'Jumlah kolom CSV tidak sesuai pada baris data ' . ($total + 2)
                );
            }

            $data = array_combine($headers, $values);

            $gender = strtoupper(trim($data['gender']));
            $day = filter_var($data['day'], FILTER_VALIDATE_INT);

            if (
                !in_array($gender, ['L', 'P'], true) ||
                $day === false ||
                $day < 0 ||
                !is_numeric($data['l_value']) ||
                !is_numeric($data['m_value']) ||
                !is_numeric($data['s_value']) ||
                (float) $data['m_value'] <= 0 ||
                (float) $data['s_value'] <= 0
            ) {
                fclose($handle);
                throw new RuntimeException(
                    'Data LMS tidak valid pada baris ' . ($total + 2)
                );
            }

            $batch[] = [
                'gender' => $gender,
                'day' => $day,
                'l_value' => $data['l_value'],
                'm_value' => $data['m_value'],
                's_value' => $data['s_value'],
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $total++;

            // Masukkan data setiap 500 baris
            if (count($batch) >= 500) {
                DB::table('lms_standards')->upsert(
                    $batch,
                    ['gender', 'day'],
                    ['l_value', 'm_value', 's_value', 'updated_at']
                );

                $batch = [];
            }
        }

        // Masukkan sisa data
        fclose($handle);

        if (!empty($batch)) {
            DB::table('lms_standards')->upsert(
                $batch,
                ['gender', 'day'],
                ['l_value', 'm_value', 's_value', 'updated_at']
            );
        }

        $this->command->info(
            "Berhasil memproses {$total} data LMS."
        );
    }
}
