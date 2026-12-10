<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\NarrativeTemplate;
use App\Services\ZScoreCalculator;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class ResultController extends Controller
{
    public function index(ZScoreCalculator $calculator)
    {
        $children = Child::where('user_id', Auth::id())
            ->with(['growthMonitorings' => function ($query) {
                $query->latest('measurement_date');
            }])
            ->orderBy('name')
            ->get();

        $results = [];

        foreach ($children as $child) {
            foreach ($child->growthMonitorings as $monitoring) {
                try {
                    $calculation = $calculator->calculate($monitoring);
                    $error = null;
                } catch (RuntimeException $exception) {
                    $calculation = [
                        'age_days' => null,
                        'lms' => null,
                        'z_score' => null,
                        'category' => 'Tidak dapat dihitung',
                        'is_flagged' => false,
                    ];

                    $error = $exception->getMessage();
                }

                // Cocokkan kategori hasil dengan jenis template narasi
                $type = match ($calculation['category'] ?? null) {
                    'Normal' => 'normal',
                    'Pendek (Stunting)' => 'stunting',
                    'Sangat Pendek (Stunting Berat)' => 'severely_stunted',
                    default => null,
                };

                $narrative = null;

                // Narasi hanya diambil untuk hasil yang valid
                if (
                    $type !== null &&
                    empty($calculation['is_flagged']) &&
                    $error === null
                ) {
                    $narrative = NarrativeTemplate::where('type', $type)
                        ->where('is_active', true)
                        ->latest()
                        ->first();
                }

                $results[] = [
                    'child' => $child,
                    'monitoring' => $monitoring,
                    'calculation' => $calculation,
                    'error' => $error,
                    'narrative' => $narrative,
                ];
            }
        }

        return view('user.hasil', compact('children', 'results'));
    }
}
