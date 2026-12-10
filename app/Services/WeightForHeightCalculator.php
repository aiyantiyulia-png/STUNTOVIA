<?php

namespace App\Services;

use App\Models\GrowthMonitoring;
use App\Models\GrowthStandard;
use RuntimeException;

class WeightForHeightCalculator
{
    public function calculate(GrowthMonitoring $monitoring): array
    {
        // Ambil data anak
        $monitoring->loadMissing('child');

        $child = $monitoring->child;

        if (!$child) {
            throw new RuntimeException('Data anak tidak ditemukan.');
        }

        // Validasi jenis kelamin
        if (!in_array($child->gender, ['L', 'P'], true)) {
            throw new RuntimeException(
                'Jenis kelamin anak tidak valid.'
            );
        }

        // Ambil berat dan tinggi badan
        $weight = (float) $monitoring->weight_kg;
        $height = (float) $monitoring->height_cm;

        if ($weight <= 0 || $height <= 0) {
            throw new RuntimeException(
                'Berat dan tinggi badan harus lebih dari nol.'
            );
        }

        // Penyesuaian panjang dan tinggi badan
        $method = $monitoring->measurement_method;
        $adjustment = 0;

        if (!in_array($method, ['length', 'height'], true)) {
            throw new RuntimeException(
                'Metode pengukuran belum tercatat.'
            );
        }

        // Anak di bawah 24 bulan menggunakan standar panjang badan
        if ($method === 'height' && $height < 0) {
            throw new RuntimeException(
                'Data tinggi badan tidak valid.'
            );
        }

        $ageDays = (int) $child->birth_date
            ->diffInDays($monitoring->measurement_date);

        if ($ageDays < 731 && $method === 'height') {
            $adjustment = 0.7;
        } elseif ($ageDays >= 731 && $method === 'length') {
            $adjustment = -0.7;
        }

        $adjustedHeight = $height + $adjustment;

        // Ambil referensi LMS BB/TB berdasarkan tinggi badan
        $lms = GrowthStandard::where('indicator', 'weight_for_height')
            ->where('gender', $child->gender)
            ->where('measurement', $adjustedHeight)
            ->first();

        if (!$lms) {
            throw new RuntimeException(
                'Data referensi LMS BB/TB tidak ditemukan.'
            );
        }

        $L = (float) $lms->l_value;
        $M = (float) $lms->m_value;
        $S = (float) $lms->s_value;

        if ($M <= 0 || $S <= 0) {
            throw new RuntimeException(
                'Parameter LMS BB/TB tidak valid.'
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

        // Hasil sementara
        return [
            'weight_kg' => $weight,
            'height_cm' => $height,
            'adjusted_height_cm' => $adjustedHeight,
            'adjustment_cm' => $adjustment,
            'z_score' => round($zScore, 2),
        ];
    }
}
