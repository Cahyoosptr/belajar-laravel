<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'home']);

Route::get('/portfolio', [HomeController::class, 'portfolio']);

Route::get('/about', function () {
    return view('about', [
        'title' => 'About',
        'nama' => 'Cahyo Saputra',
        'kontak' => '0895360097883',
        'email' => 'cahyosaputa9e@gmail.com',
        'nim' => '24104410078',
        'prodi' => 'Teknik Informatika',
        'matakuliah' => 'Pemrograman Web Lanjut',
    ]);
});