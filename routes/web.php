<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Controller umum
use App\Http\Controllers\HomeController;

// Controller Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NarrativeTemplateController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ChildController as AdminChildController;
use App\Http\Controllers\Admin\GrowthMonitoringController as AdminGrowthMonitoringController;

// Controller User
use App\Http\Controllers\User\ChildController;
use App\Http\Controllers\User\GrowthMonitoringController;
use App\Http\Controllers\User\ResultController;
use App\Http\Controllers\User\GrowthRecommendationController;
use App\Http\Controllers\User\ProfileController;


// ==================================================
// HALAMAN UTAMA
// ==================================================

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])
    ->name('home');


// ==================================================
// GANTI AKUN
// ==================================================

Route::post('/switch-account', function (Request $request) {

    $email = $request->input('email');

    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return back()->withErrors([
            'email' => 'Email tidak valid.'
        ]);
    }

    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login', [
        'email' => $email
    ]);

})->middleware('auth')->name('account.switch');


// ==================================================
// ADMIN STUNTOVIA
// ==================================================

Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Data Pengguna
        Route::resource('users', UserController::class)
            ->except(['show']);

        Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])
            ->name('users.toggle-active');

        // Data Anak
        Route::get('/children', [AdminChildController::class, 'index'])
            ->name('children.index');

        // Data Pemantauan
        Route::get('/monitorings', [AdminGrowthMonitoringController::class, 'monitorings'])
            ->name('monitorings.index');

        // Hasil Z-score
        Route::get('/results', [AdminGrowthMonitoringController::class, 'index'])
            ->name('results.index');

        // Edukasi Stunting
        Route::resource('educations', EducationController::class)
            ->except(['show']);

        // Template Narasi
        Route::resource('narrative-templates', NarrativeTemplateController::class);

        // Laporan STUNTOVIA
        Route::get('reports', [ReportController::class, 'index'])
            ->name('reports.index');
    });


// ==================================================
// USER STUNTOVIA
// ==================================================

Route::middleware(['auth'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        // ------------------------------------------
        // DASHBOARD
        // ------------------------------------------

        Route::get('/dashboard', function () {
            return view('user.dashboard');
        })->name('dashboard');

        Route::get('/kalkulator', function () {
    return view('user.kalkulator');
})->name('kalkulator');

        Route::get('/accounts', function () {
            return view('user.accounts');
        })->name('accounts');


        // ------------------------------------------
        // PROFIL
        // ------------------------------------------

        Route::get('/profil', [ProfileController::class, 'index'])
            ->name('profil');

        Route::get('/profil/edit', function () {
            return view('user.edit-profil');
        })->name('profil.edit');

        Route::put('/profil', [ProfileController::class, 'update'])
            ->name('profil.update');

        Route::get('/profil/foto', function () {
            return view('user.foto-profil');
        })->name('profil.foto');

        Route::put('/profil/foto', [ProfileController::class, 'updatePhoto'])
            ->name('profil.foto.update');

        Route::delete('/profil/foto', [ProfileController::class, 'deletePhoto'])
            ->name('profil.foto.delete');

        Route::get('/profil/keamanan', function () {
            return view('user.keamanan-akun');
        })->name('profil.keamanan');

        Route::get('/profil/pengaturan', function () {
            return view('user.pengaturan-akun');
        })->name('profil.pengaturan');

        Route::put('/profil/password', [ProfileController::class, 'updatePassword'])
            ->name('profil.password');
        
// DATA ANAK
Route::get('/anak', [ChildController::class, 'index'])
    ->name('anak');

Route::get('/anak/tambah', [ChildController::class, 'create'])
    ->name('anak.create');

Route::post('/anak', [ChildController::class, 'store'])
    ->name('anak.store');

Route::get('/anak/{id}/edit', [ChildController::class, 'edit'])
    ->name('anak.edit');

Route::put('/anak/{id}', [ChildController::class, 'update'])
    ->name('anak.update');

Route::delete('/anak/{id}', [ChildController::class, 'destroy'])
    ->name('anak.destroy');

// KALKULATOR MPH
Route::get('/kalkulator-mph', [ChildController::class, 'mphForm'])
    ->name('mph.form');

Route::post('/kalkulator-mph', [ChildController::class, 'calculateMph'])
    ->name('mph.calculate');

// HASIL MPH
Route::get('/estimasi-tinggi', [ChildController::class, 'mph'])
    ->name('mph');

        // ------------------------------------------
        // PEMANTAUAN PERTUMBUHAN
        // ------------------------------------------

        Route::get('/pemantauan', [GrowthMonitoringController::class, 'index'])
            ->name('pemantauan');

        Route::get('/pemantauan/tambah', [GrowthMonitoringController::class, 'create'])
            ->name('pemantauan.create');

        Route::post('/pemantauan', [GrowthMonitoringController::class, 'store'])
            ->name('pemantauan.store');


        // ------------------------------------------
        // HASIL PEMERIKSAAN
        // ------------------------------------------

        Route::get('/hasil', [ResultController::class, 'index'])
            ->name('hasil');


        // ------------------------------------------
        // REKOMENDASI
        // ------------------------------------------

        Route::get('/rekomendasi', [GrowthRecommendationController::class, 'index'])
            ->name('rekomendasi');


        // ------------------------------------------
        // EDUKASI
        // ------------------------------------------

        Route::get('/edukasi', function () {
            return view('user.edukasi');
        })->name('edukasi');


        // ------------------------------------------
        // PENGATURAN BAHASA
        // ------------------------------------------

        Route::post('/language/switch', function (Request $request) {

            $language = $request->input('language');

            if (in_array($language, ['id', 'en'])) {
                session(['locale' => $language]);
            }

            return redirect()->back();

        })->name('language.switch');

    });
