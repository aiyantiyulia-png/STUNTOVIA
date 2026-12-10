<?php

namespace App\Services;

use App\Models\GrowthMonitoring;
use App\Models\LmsStandard;
use Carbon\Carbon;
use RuntimeException;

class ZScoreCalculator
{
    public function calculate(GrowthMonitoring $monitoring): array
    {
        // Ambil data anak
        $monitoring->loadMissing('child');

        $child = $monitoring->child;

        if (!$child) {
            throw new RuntimeException('Data anak tidak ditemukan.');
        }

        // Hitung umur dalam hari
        $birthDate = Carbon::parse($child->birth_date)->startOfDay();

        $measurementDate = Carbon::parse(
            $monitoring->measurement_date
        )->startOfDay();

        if ($measurementDate->lt($birthDate)) {
            throw new RuntimeException(
                'Tanggal pemeriksaan tidak boleh sebelum tanggal lahir.'
            );
        }

        $ageDays = (int) $birthDate->diffInDays($measurementDate);

        // Validasi jenis kelamin
        if (!in_array($child->gender, ['L', 'P'], true)) {
            throw new RuntimeException(
                'Jenis kelamin anak tidak valid.'
            );
        }

        // Referensi LMS tersedia sampai hari ke-1856
        if ($ageDays > 1856) {
            throw new RuntimeException(
                'Umur anak berada di luar rentang referensi LMS (0-1856 hari).'
            );
        }

        // Periksa metode pengukuran
        $method = $monitoring->measurement_method;

        if (!in_array($method, ['length', 'height'], true)) {
            throw new RuntimeException(
                'Metode pengukuran belum tercatat. Silakan perbarui data pemeriksaan.'
            );
        }

        // Ambil hasil pengukuran asli
        $x = (float) $monitoring->height_cm;

        if ($x <= 0) {
            throw new RuntimeException(
                'Hasil pengukuran harus lebih dari nol.'
            );
        }

        // Penyesuaian panjang dan tinggi badan
        // Usia < 731 hari: standar panjang badan
        // Usia >= 731 hari: standar tinggi badan

        $adjustment = 0;

        if ($ageDays < 731 && $method === 'height') {

            // Tinggi berdiri pada anak < 24 bulan
            // dikonversi menjadi panjang badan
            $adjustment = 0.7;

        } elseif ($ageDays >= 731 && $method === 'length') {

            // Panjang berbaring pada anak >= 24 bulan
            // dikonversi menjadi tinggi badan
            $adjustment = -0.7;
        }

        $adjustedMeasurement = $x + $adjustment;

        // Ambil referensi LMS
        $lms = LmsStandard::where('gender', $child->gender)
            ->where('day', $ageDays)
            ->first();

        if (!$lms) {
            throw new RuntimeException(
                'Data referensi LMS tidak ditemukan.'
            );
        }

        $L = (float) $lms->l_value;
        $M = (float) $lms->m_value;
        $S = (float) $lms->s_value;

        if ($M <= 0 || $S <= 0) {
            throw new RuntimeException(
                'Parameter LMS tidak valid.'
            );
        }

        // Perhitungan Z-score LMS
        if (abs($L) < 0.0000001) {

            $zRaw = log($adjustedMeasurement / $M) / $S;

        } else {

            $zRaw = (
                pow($adjustedMeasurement / $M, $L) - 1
            ) / ($L * $S);

        }

        // Menghitung nilai pengukuran pada batas SD
        $measurementAtZ = function (float $z) use ($L, $M, $S) {

            if (abs($L) < 0.0000001) {
                return $M * exp($S * $z);
            }

            $base = 1 + ($L * $S * $z);

            if ($base <= 0) {
                throw new RuntimeException(
                    'Perhitungan batas SD tidak valid.'
                );
            }

            return $M * pow($base, 1 / $L);
        };

        // Koreksi SD23 untuk nilai di luar rentang -3 sampai +3
        if ($zRaw > 3) {

            $sd3Pos = $measurementAtZ(3);
            $sd2Pos = $measurementAtZ(2);

            $zScore = 3 + (
                ($adjustedMeasurement - $sd3Pos) /
                ($sd3Pos - $sd2Pos)
            );

        } elseif ($zRaw < -3) {

            $sd3Neg = $measurementAtZ(-3);
            $sd2Neg = $measurementAtZ(-2);

            $zScore = -3 + (
                ($adjustedMeasurement - $sd3Neg) /
                ($sd2Neg - $sd3Neg)
            );

        } else {

            $zScore = $zRaw;

        }

       
// Pemeriksaan nilai ekstrem berdasarkan flag WHO
$isFlagged = $zScore < -6 || $zScore > 6;

// Tentukan kategori PB/U atau TB/U
if ($isFlagged) {

    $category = 'Perlu Verifikasi';

} elseif ($zScore < -3) {

    $category = 'Sangat Pendek (Stunting Berat)';

} elseif ($zScore < -2) {

    $category = 'Pendek (Stunting)';

} elseif ($zScore <= 3) {

    $category = 'Normal';

} else {

    $category = 'Tinggi';

}


        return [
            'age_days' => $ageDays,
            'lms' => [
                'L' => $L,
                'M' => $M,
                'S' => $S,
            ],
            'original_measurement_cm' => $x,
            'adjusted_measurement_cm' => $adjustedMeasurement,
            'adjustment_cm' => $adjustment,
            'measurement_method' => $method,
            'z_score' => round($zScore, 2),
            'category' => $category,
            'is_flagged' => $isFlagged,
        ];
    }
}
