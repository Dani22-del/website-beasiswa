

<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataSiswaController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\RangkingController;
use Illuminate\Support\Facades\Route;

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


    Route::get('/welcome', function () {
        return view('welcome');
    });

   Route::group(['prefix' => 'login'], function () {
    Route::get('/', [LoginController::class, 'login'])->name('login')->middleware('guest');
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');
    Route::post('/aksi_login', [LoginController::class, 'aksi_login'])->name('aksi_login')->middleware('guest');
});

Route::middleware('cekstatus')->group(function () {
    // Dashboard umum atau home
    Route::get('/dashboard', [DashboardController::class, 'main'])
         ->name('dashboard.main');

    Route::prefix('kriteria/{kriteria}/nilai')
     ->name('kriteria.nilai.')
     ->group(function() {
         // GET  /kriteria/{kriteria}/nilai
         Route::get('/', [NilaiController::class, 'index'])
              ->name('index');
 
         // POST /kriteria/{kriteria}/nilai/add    → untuk load form via AJAX
         Route::post('add', [NilaiController::class, 'addNilai'])
              ->name('add');
 
         // POST /kriteria/{kriteria}/nilai       → store/update
         Route::post('/', [NilaiController::class, 'store'])
              ->name('store');
 
         // DELETE /kriteria/{kriteria}/nilai/{nilai}
              Route::delete('{nilai}', [NilaiController::class, 'destroy'])->name('destroy');

     });


    Route::group(['prefix' => 'kriteria'], function () {
        Route::get('/', [KriteriaController::class, 'index'])->name('data-kriteria');
        Route::post('/add-kriteria', [KriteriaController::class, 'addKriteria'])->name('form-add-kriteria');
        Route::post('/store-kriteria', [KriteriaController::class, 'store'])->name('store-kriteria');
        Route::post('/delete-kriteria', [KriteriaController::class, 'destroy'])->name('destroy-kriteria');
    });
    Route::group(['prefix' => 'data-siswa'], function () {
        Route::get('/', [DataSiswaController::class, 'index'])->name('data-siswa');
        Route::get('/formulir', [DataSiswaController::class, 'formulir'])->name('formulir');
        Route::post('/add-data-siswa', [DataSiswaController::class, 'addDataSiswa'])->name('form-add-data-siswa');
        Route::post('/add-formulir', [DataSiswaController::class, 'addFormulir'])->name('form-add-formulir');
        Route::post('/simpan-data-siswa', [DataSiswaController::class, 'storeFormulir'])->name('simpan-formulir-siswa');
        Route::post('/store-data-siswa', [DataSiswaController::class, 'store'])->name('store-data-siswa');
        Route::post('/delete-data-siswa', [DataSiswaController::class, 'destroy'])->name('destroy-data-siswa');
    });
    Route::group(['prefix' => 'rangking'], function () {
        Route::get('/', [RangkingController::class, 'index'])->name('rangking');
        Route::get('/rangking/get-nilai-preferensi', [RangkingController::class, 'getPreferensi'])
     ->name('rangking.get-nilai');
        Route::post('/add-rangking', [RangkingController::class, 'addDataRangking'])->name('form-add-rangking');
        Route::post('/detail-rangking', [RangkingController::class, 'detailRangking'])->name('form-detail-rangking');
        Route::post('/store-rangking', [RangkingController::class, 'store'])->name('store-rangking');
        Route::post('/delete-rangking', [RangkingController::class, 'destroy'])->name('destroy-rangking');
    });
    Route::group(['prefix' => 'laporan'], function () {
        Route::get('/', [LaporanController::class, 'index'])->name('laporan');
        Route::post('/add-laporan', [LaporanController::class, 'addDatalaporan'])->name('form-add-laporan');
        Route::post('/detail-laporan', [LaporanController::class, 'detaillaporan'])->name('form-detail-laporan');
        Route::post('/store-laporan', [LaporanController::class, 'store'])->name('store-laporan');
        Route::post('/delete-laporan', [LaporanController::class, 'destroy'])->name('destroy-laporan');
    });
    Route::group(['prefix' => 'data-pengguna'], function () {
        Route::get('/', [PenggunaController::class, 'index'])->name('data-pengguna');
        Route::post('/add-data-pengguna', [PenggunaController::class, 'addDataPengguna'])->name('form-add-data-pengguna');
        Route::post('/detail-data-pengguna', [PenggunaController::class, 'detaillaporan'])->name('form-detail-data-pengguna');
        Route::post('/store-data-pengguna', [PenggunaController::class, 'store'])->name('store-data-pengguna');
        Route::post('/delete-data-pengguna', [PenggunaController::class, 'destroy'])->name('destroy-data-pengguna');
    });
});