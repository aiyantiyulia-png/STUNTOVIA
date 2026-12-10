<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\GrowthMonitoring;
use App\Services\ZScoreCalculator;
use Illuminate\Http\Request;
use RuntimeException;

class ReportController extends Controller
{
    public function index(Request $request, ZScoreCalculator $calculator)
    {
        $query = GrowthMonitoring::with(['child.user'])
            ->latest('measurement_date');

        // Filter periode pemeriksaan
        if ($request->filled('start_date')) {
            $query->whereDate(
                'measurement_date',
                '>=',
                $request->start_date
            );
        }

        if ($request->filled('end_date')) {
            $query->whereDate(
                'measurement_date',
                '<=',
                $request->end_date
            );
        }

        // Ambil data pemantauan
        $monitorings = $query->get();

        $results = [];
        $categories = [
            'Normal' => 0,
            'Pendek (Stunting)' => 0,
            'Sangat Pendek (Stunting Berat)' => 0,
            'Perlu Verifikasi' => 0,
            'Tinggi' => 0,
            'Tidak dapat dihitung' => 0,
        ];

        foreach ($monitorings as $monitoring) {
            try {
                $calculation = $calculator->calculate($monitoring);
                $category = $calculation['category'];
            } catch (RuntimeException $exception) {
                $calculation = [
                    'z_score' => null,
                    'category' => 'Tidak dapat dihitung',
                ];

                $category = 'Tidak dapat dihitung';
            }

            $categories[$category]++;

            $results[] = [
                'monitoring' => $monitoring,
                'calculation' => $calculation,
            ];
        }

        return view('admin.reports.index', [
            'results' => $results,
            'totalChildren' => Child::count(),
            'totalMonitorings' => $monitorings->count(),
            'categories' => $categories,
        ]);
    }
}
