<?php

use App\Livewire\Auth\Login;
use App\Livewire\Home;
use App\Livewire\GuruKelas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KelasController;
use App\Livewire\Elibrary;
use App\Livewire\Kelas;

Route::get('/', function () {
    return redirect()->route('home');
})->middleware('auth');

Route::get('/login', Login::class)->name('login')->middleware('guest');
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

Route::get('/home', Home::class)->name('home')->middleware('auth');
Route::get('/kelas', Kelas::class)->name('kelas')->middleware('auth');
Route::get('/kelas/{id}', [KelasController::class, 'detail'])->name('kelas.detail');
Route::get('/library', Elibrary::class)->name('library')->middleware('auth');
