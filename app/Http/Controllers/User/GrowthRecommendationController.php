<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\GrowthRecommendation;
use App\Services\ZScoreCalculator;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class GrowthRecommendationController extends Controller
{
    public function index(ZScoreCalculator $calculator)
    {
        // Ambil anak milik pengguna yang sedang login
        $children = Child::where('user_id', Auth::id())
            ->with(['growthMonitorings' => function ($query) {
                $query->latest('measurement_date')
                    ->latest('id');
            }])
            ->orderBy('name')
            ->get();

        $recommendationResults = [];

        foreach ($children as $child) {

            // Ambil pemeriksaan terbaru setiap anak
            $monitoring = $child->growthMonitorings->first();

            if (!$monitoring) {
                $recommendationResults[] = [
                    'child' => $child,
                    'monitoring' => null,
                    'calculation' => null,
                    'recommendations' => collect(),
                    'error' => 'Belum ada data pemeriksaan.',
                ];

                continue;
            }

            try {

                // Hitung Z-score
                $calculation = $calculator->calculate($monitoring);

                // Cocokkan kategori dengan kategori rekomendasi
                $categoryKey = match ($calculation['category']) {

                    'Sangat Pendek (Stunting Berat)' => 'very_short',

                    'Pendek (Stunting)' => 'short',

                    'Normal' => 'normal',

                    'Tinggi' => 'tall',

                    'Perlu Verifikasi' => 'verify',

                    default => null,
                };

                // Ambil rekomendasi yang sesuai
                $recommendations = $categoryKey
                    ? GrowthRecommendation::where('category_key', $categoryKey)
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->get()
                    : collect();

                $error = null;

            } catch (RuntimeException $exception) {

                $calculation = null;
                $recommendations = collect();
                $error = $exception->getMessage();
            }

            $recommendationResults[] = [
                'child' => $child,
                'monitoring' => $monitoring,
                'calculation' => $calculation,
                'recommendations' => $recommendations,
                'error' => $error,
            ];
        }

        return view('user.rekomendasi', compact(
            'recommendationResults'
        ));
    }
}
