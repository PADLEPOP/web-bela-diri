<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\loginController;
use App\Http\Controllers\Auth\registerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JenisBeladiriController;
use App\Http\Controllers\PembayaranMembershipController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SyaratController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;



Route::get('/profile', [ProfileController::class, 'show'])->name('profile');

// Route untuk halaman login admin
Route::get('admin/login', [AdminController::class, 'TampilkanAdmin'])->name('admin.login');
Route::post('admin/login', [AdminController::class, 'loginAdmin'])->name('admin.login');

// Route dengan middleware auth:admin
Route::middleware(['auth:admin'])->group(function () {
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

    // Route untuk update membership
    Route::put('admin/memberships/{id}', [AdminController::class, 'updateMembership'])->name('admin.memberships.update');

    // Route untuk delete membership
    Route::delete('admin/memberships/{id}', [AdminController::class, 'deleteMembership'])->name('admin.memberships.delete');

    Route::put('admin/jadwal/{id}', [AdminController::class, 'updateJadwal'])->name('admin.jadwal.update');
    Route::delete('admin/jadwal/{id}', [AdminController::class, 'destroy'])->name('admin.jadwal.delete');


// Route untuk menampilkan form tambah jadwal
Route::get('admin/jadwal/add', [AdminController::class, 'showAddJadwalForm'])->name('admin.jadwal.add');
Route::post('admin/jadwal/add', [AdminController::class, 'addJadwal'])->name('admin.jadwal.store');


});


Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

Route::post('/bayar', [PembayaranMembershipController::class, 'store'])->name('bayar')->middleware('auth');
Route::get('/idcard', [PembayaranMembershipController::class, 'showIDCard'])->name('idcard')->middleware('auth');

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/class', [ClassController::class, 'index'])->name('class')->middleware('auth');
Route::get('/about_us', [AboutUsController::class, 'index'])->name('about_us')->middleware('auth');
Route::get('/karate', [JenisBeladiriController::class, 'showKarate',])->name('karate')->middleware('auth');
Route::get('/taekwondo', [JenisBeladiriController::class, 'showTaekwondo',])->name('taekwondo')->middleware('auth');
Route::get('/judo', [JenisBeladiriController::class, 'showJudo',])->name('judo')->middleware('auth');
Route::get('/muaythai', [JenisBeladiriController::class, 'showMuay_Thai',])->name('muaythai')->middleware('auth');
Route::get('/kravmaga', [JenisBeladiriController::class, 'showKrav_Maga',])->name('kravmaga')->middleware('auth');
Route::get('/Wing_Chun', [JenisBeladiriController::class, 'showWing_Chun',])->name('Wing_Chun')->middleware('auth');
Route::get('/Silat', [JenisBeladiriController::class, 'showSilat',])->name('Silat')->middleware('auth');
Route::get('/Boxing', [JenisBeladiriController::class, 'showBoxing',])->name('Boxing')->middleware('auth');
Route::get('/syarat', [SyaratController::class, 'index',])->name('syarat')->middleware('auth');

Route::get('/', function () {
    return view('welcome');
});
Route::get('/navbar', function () {
    return view('navbar');
});
Route::get('/footer', function () {
    return view('footer');
});
