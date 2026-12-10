<?php

namespace App\Services;

use App\Models\GrowthMonitoring;
use App\Models\GrowthStandard;
use Carbon\Carbon;
use RuntimeException;

class WeightForAgeCalculator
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

        // Batas referensi BB/U usia 0–5 tahun
        if ($ageDays > 1856) {
            throw new RuntimeException(
                'Umur anak berada di luar rentang referensi BB/U.'
            );
        }

        // Ambil berat badan
        $weight = (float) $monitoring->weight_kg;

        if ($weight <= 0) {
            throw new RuntimeException(
                'Berat badan harus lebih dari nol.'
            );
        }

        // Ambil referensi LMS BB/U
        $lms = GrowthStandard::where('indicator', 'weight_for_age')
            ->where('gender', $child->gender)
            ->where('measurement', $ageDays)
            ->first();

        if (!$lms) {
            throw new RuntimeException(
                'Data referensi LMS BB/U tidak ditemukan.'
            );
        }

        $L = (float) $lms->l_value;
        $M = (float) $lms->m_value;
        $S = (float) $lms->s_value;

        if ($M <= 0 || $S <= 0) {
            throw new RuntimeException(
                'Parameter LMS BB/U tidak valid.'
            );
        }

        // Perhitungan Z-score LMS
        if (abs($L) < 0.0000001) {
            $zScore = log($weight / $M) / $S;
        } else {
            $zScore = (
                pow($weight / $M, $L) - 1
            ) / ($L * $S);
        }

        // Kategori BB/U
        if ($zScore < -3) {
            $category = 'Berat badan sangat kurang';
        } elseif ($zScore < -2) {
            $category = 'Berat badan kurang';
        } elseif ($zScore <= 1) {
            $category = 'Berat badan normal';
        } else {
            $category = 'Risiko berat badan lebih';
        }

        return [
            'age_days' => $ageDays,
            'weight_kg' => $weight,
            'lms' => [
                'L' => $L,
                'M' => $M,
                'S' => $S,
            ],
            'z_score' => round($zScore, 2),
            'category' => $category,
            'is_flagged' => $zScore < -6 || $zScore > 5,
        ];
    }
}
