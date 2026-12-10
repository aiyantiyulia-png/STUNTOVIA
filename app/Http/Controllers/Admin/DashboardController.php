<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Child;
use App\Models\GrowthMonitoring;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Ringkasan data
        $totalUsers = User::where('role', '!=', 'admin')->count();
        $totalChildren = Child::count();
        $totalMonitorings = GrowthMonitoring::count();

        // Pemeriksaan bulan ini
        $monthlyMonitorings = GrowthMonitoring::whereBetween(
            'measurement_date',
            [now()->startOfMonth(), now()->endOfMonth()]
        )->count();

        // Grafik enam bulan terakhir
        $chartLabels = [];
        $chartData = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);

            $chartLabels[] = $month->translatedFormat('M Y');

            $chartData[] = GrowthMonitoring::whereYear(
                'measurement_date',
                $month->year
            )->whereMonth(
                'measurement_date',
                $month->month
            )->count();
        }

        // Lima pengguna terbaru
        $latestUsers = User::where('role', '!=', 'admin')
            ->latest()
            ->take(5)
            ->get();

        // Lima data anak terbaru
        $latestChildren = Child::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Lima pemeriksaan terbaru
        $latestMonitorings = GrowthMonitoring::with('child')
            ->latest('measurement_date')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalChildren',
            'totalMonitorings',
            'monthlyMonitorings',
            'chartLabels',
            'chartData',
            'latestUsers',
            'latestChildren',
            'latestMonitorings'
        ));
    }
}
