<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\GrowthMonitoring;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class GrowthMonitoringController extends Controller
{
    public function index(\App\Services\ZScoreCalculator $calculator)
{
    $children = Child::where('user_id', Auth::id())
        ->with(['growthMonitorings' => function ($query) {
            $query->latest('measurement_date');
        }])
        ->orderBy('name')
        ->get();

    foreach ($children as $child) {
        foreach ($child->growthMonitorings as $record) {
            try {
                $record->zscore_result = $calculator->calculate($record);
            } catch (\RuntimeException $e) {
                $record->zscore_result = null;
            }
        }
    }

    return view('user.pemantauan', compact('children'));
}

    public function create()
    {
        $children = Child::where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view('user.pemantauan.create', compact('children'));
    }

    public function store(Request $request)
    {
       $validated = $request->validate([
    'child_id' => [
        'required',
        Rule::exists('children', 'id')
            ->where(fn ($query) => $query->where('user_id', Auth::id())),
    ],

    'measurement_date' => 'required|date|before_or_equal:today',
    'weight_kg' => 'required|numeric|gt:0',
    'height_cm' => 'required|numeric|gt:0',
    'measurement_method' => 'required|in:length,height',
    'notes' => 'nullable|string|max:2000',
]);

    $child = Child::where('user_id', Auth::id())
    ->findOrFail($validated['child_id']);

$birthDate = \Carbon\Carbon::parse($child->birth_date)->startOfDay();
$measurementDate = \Carbon\Carbon::parse($validated['measurement_date'])->startOfDay();

if ($measurementDate->lt($birthDate)) {
    return back()->withInput()->withErrors([
        'measurement_date' => 'Tanggal pemeriksaan tidak boleh sebelum tanggal lahir anak.'
    ]);
}

$ageDays = (int) $birthDate->diffInDays($measurementDate);

if ($ageDays > 1856) {
    return back()->withInput()->withErrors([
        'measurement_date' => "Usia anak saat pemeriksaan adalah {$ageDays} hari. Batas maksimal perhitungan Z-score adalah 1.856 hari."
    ]);
}

        GrowthMonitoring::create($validated);

        return redirect()
            ->route('user.pemantauan')
            ->with('success', 'Data pemantauan berhasil disimpan!');
    }
}
