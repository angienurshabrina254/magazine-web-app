
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\MagazineController;


Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('magazines.index'); // or your authenticated view
    } else {
        return redirect()->route('login');
    }
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::resource('magazines', MagazineController::class)->middleware('auth');
Route::get('/magazines/{magazine}/download', [MagazineController::class, 'download'])->name('magazines.download')->middleware('auth');