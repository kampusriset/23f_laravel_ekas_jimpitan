<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlotJimpitController;
use App\Http\Controllers\AmbilJimpitController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\RekapController;
use App\Models\AmbilJimpit;
use Illuminate\Routing\Route as RoutingRoute;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/plot-jimpit', [PlotJimpitController::class, 'index'])->name('plot.index');
    Route::get('/plot-jimpit/create', [PlotJimpitController::class, 'create'])->name('plot.create');
    Route::post('/plot-jimpit', [PlotJimpitController::class, 'store'])->name('plot.store');

    Route::get('/ambil-jimpit', [AmbilJimpitController::class, 'index'])->name('ambil.index');
    Route::get('/ambil-jimpit/create', [AmbilJimpitController::class, 'create'])->name('ambil.create');
    Route::post('/ambil-jimpit', [AmbilJimpitController::class, 'store'])->name('ambil.store');

    Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index');
    Route::get('/rekap/create', [RekapController::class, 'create'])->name('rekap.create');
    Route::post('/rekap', [RekapController::class, 'store'])->name('rekap.store');

    Route::get('/ambil-jimpit/{id}/edit', [AmbilJimpitController::class, 'edit'])->name('ambil.edit');
    Route::put('/ambil-jimpit/{id}', [AmbilJimpitController::class, 'update'])->name('ambil.update');
    Route::delete('/ambil-jimpit/{id}', [AmbilJimpitController::class, 'destroy'])->name('ambil.destroy');

    Route::get('/rekap/{id}/edit', [RekapController::class, 'edit'])->name('rekap.edit');
    Route::put('/rekap{id}', [RekapController::class, 'update'])->name('rekap.update');
    Route::delete('/rekap/{id}', [RekapController::class, 'destroy'])->name('rekap.destroy');

    Route::get('/pengeluaran', [PengeluaranController::class, 'index'])->name('pengeluaran.index');
    Route::get('/pengeluaran/create', [PengeluaranController::class, 'create'])->name('pengeluaran.create');
    Route::post('/pengeluaran', [PengeluaranController::class, 'store'])->name('pengeluaran.store');

    Route::get('/pengeluaran/{id}/edit', [PengeluaranController::class, 'edit'])->name('pengeluaran.edit');
    Route::put('/pengeluaran/{id}', [PengeluaranController::class, 'update'])->name('pengeluaran.update');
    Route::delete('/pengeluaran/{id}', [PengeluaranController::class, 'destroy'])->name('pengeluaran.destroy');

    Route::get('/plot-jimpit/{id}/edit', [PlotJimpitController::class, 'edit'])->name('plot.edit');
    Route::put('/plot-jimpit/{id}', [PlotJimpitController::class, 'update'])->name('plot.update');
    Route::delete('/plot-jimpit/{id}', [PlotJimpitController::class, 'destroy'])->name('plot.destroy');

    Route::get('/rekap/chart', [RekapController::class, 'chart'])->name('rekap.chart');
    
});

require __DIR__.'/auth.php';
