<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class GrowthStandardSeeder extends Seeder
{
    public function run(): void
    {
        $files = [
            'weight_for_age' => database_path(
                'seeders/data/weight_for_age_reference.csv'
            ),
            'weight_for_height' => database_path(
                'seeders/data/weight_for_height_reference.csv'
            ),
        ];

        $required = [
            'gender',
            'measurement',
            'l_value',
            'm_value',
            's_value',
        ];

        foreach ($files as $indicator => $file) {

            if (!file_exists($file)) {
                $this->command->warn(
                    "File {$indicator} belum tersedia. Dilewati."
                );
                continue;
            }

            $handle = fopen($file, 'r');

            if ($handle === false) {
                throw new RuntimeException(
                    "File {$indicator} gagal dibuka."
                );
            }

            $headers = fgetcsv($handle);

            if (!$headers) {
                fclose($handle);
                throw new RuntimeException(
                    "Header CSV {$indicator} tidak ditemukan."
                );
            }

            $headers = array_map(
                fn ($header) => trim(
                    str_replace("\xEF\xBB\xBF", '', $header)
                ),
                $headers
            );

            if ($headers !== $required) {
                fclose($handle);
                throw new RuntimeException(
                    "Kolom CSV {$indicator} tidak sesuai."
                );
            }

            $batch = [];
            $total = 0;
            $now = now();

            while (($values = fgetcsv($handle)) !== false) {

                if (count($values) !== count($headers)) {
                    fclose($handle);
                    throw new RuntimeException(
                        "Jumlah kolom tidak sesuai pada {$indicator}, baris "
                        . ($total + 2)
                    );
                }

                $data = array_combine($headers, $values);

                $gender = strtoupper(trim($data['gender']));
                $measurement = trim($data['measurement']);

                if (
                    !in_array($gender, ['L', 'P'], true) ||
                    !is_numeric($measurement) ||
                    (float) $measurement < 0 ||
                    !is_numeric($data['l_value']) ||
                    !is_numeric($data['m_value']) ||
                    !is_numeric($data['s_value']) ||
                    (float) $data['m_value'] <= 0 ||
                    (float) $data['s_value'] <= 0
                ) {
                    fclose($handle);
                    throw new RuntimeException(
                        "Data tidak valid pada {$indicator}, baris "
                        . ($total + 2)
                    );
                }

                $batch[] = [
                    'indicator' => $indicator,
                    'gender' => $gender,
                    'measurement' => $measurement,
                    'l_value' => $data['l_value'],
                    'm_value' => $data['m_value'],
                    's_value' => $data['s_value'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                $total++;

                if (count($batch) >= 500) {
                    $this->insertBatch($batch);
                    $batch = [];
                }
            }

            fclose($handle);

            if (!empty($batch)) {
                $this->insertBatch($batch);
            }

            $this->command->info(
                "Berhasil memproses {$total} data {$indicator}."
            );
        }
    }

    private function insertBatch(array $batch): void
    {
        DB::table('growth_standards')->upsert(
            $batch,
            ['indicator', 'gender', 'measurement'],
            ['l_value', 'm_value', 's_value', 'updated_at']
        );
    }
}
