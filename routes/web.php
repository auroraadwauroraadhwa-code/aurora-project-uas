<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\KategoriMakananController;
use App\Http\Controllers\Admin\MenuMakananController;
use App\Http\Controllers\Admin\ProgramDietController;
use App\Http\Controllers\User\ProgramUserController;
use App\Http\Controllers\User\ProgressDietController;
use App\Http\Controllers\User\ProfileController;

use App\Http\Controllers\User\DashboardController as UserDashboard;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

Auth::routes();

Route::get('/home', function () {
    if (auth()->user()->role == 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.dashboard');
})->middleware('auth')->name('home');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminDashboard::class, 'index'])
        ->name('admin.dashboard');

    Route::resource('kategori', KategoriMakananController::class);

    Route::resource('menu-makanan', MenuMakananController::class);
    
    Route::resource('program-diet', ProgramDietController::class);

});

/*
|--------------------------------------------------------------------------
| User
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/user/dashboard', [UserDashboard::class, 'index'])
        ->name('user.dashboard');

    Route::get('/pilih-program', [ProgramUserController::class, 'index'])
        ->name('pilih-program');

    Route::post('/pilih-program', [ProgramUserController::class, 'store'])
        ->name('pilih-program.store');

    Route::resource('progress-diet', ProgressDietController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::get('/program-saya', [ProgramUserController::class, 'show'])
    ->name('program-saya');

});
