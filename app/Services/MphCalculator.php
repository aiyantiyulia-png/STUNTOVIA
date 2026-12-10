<?php

namespace App\Services;

use App\Models\Child;
use InvalidArgumentException;

class MphCalculator
{
    public function calculate(Child $child): array
    {
        if (!$child->father_height || !$child->mother_height) {
            throw new InvalidArgumentException(
                'Tinggi badan ayah dan ibu harus diisi.'
            );
        }

        $father = (float) $child->father_height;
        $mother = (float) $child->mother_height;

        if ($child->gender === 'L') {
            $mph = ($father + $mother + 13) / 2;
        } elseif ($child->gender === 'P') {
            $mph = ($father + $mother - 13) / 2;
        } else {
            throw new InvalidArgumentException(
                'Jenis kelamin anak tidak valid.'
            );
        }

        return [
            'target_height' => round($mph, 2),
            'lower_limit' => round($mph - 8.5, 2),
            'upper_limit' => round($mph + 8.5, 2),
        ];
    }
}