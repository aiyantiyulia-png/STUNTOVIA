<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GrowthMonitoring;
use App\Services\ZScoreCalculator;
use RuntimeException;

class GrowthMonitoringController extends Controller
{
    // ==========================================
    // DATA PEMANTAUAN
    // ==========================================

    public function monitorings()
    {
        $monitorings = GrowthMonitoring::with('child.user')
            ->latest('measurement_date')
            ->paginate(15);

        return view('admin.monitorings.index', compact('monitorings'));
    }


    // ==========================================
    // HASIL Z-SCORE
    // ==========================================

    public function index(ZScoreCalculator $calculator)
    {
        $monitorings = GrowthMonitoring::with('child.user')
            ->latest('measurement_date')
            ->paginate(15);

        $results = [];

        foreach ($monitorings as $monitoring) {

            try {
                $calculation = $calculator->calculate($monitoring);
                $error = null;

            } catch (RuntimeException $exception) {

                $calculation = [
                    'age_days' => null,
                    'z_score' => null,
                    'category' => 'Tidak dapat dihitung',
                    'is_flagged' => false,
                ];

                $error = $exception->getMessage();
            }

            $results[] = [
                'monitoring' => $monitoring,
                'calculation' => $calculation,
                'error' => $error,
            ];
        }

        return view('admin.results.index', compact(
            'results',
            'monitorings'
        ));
    }
}
