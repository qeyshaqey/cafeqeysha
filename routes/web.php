<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'nama' => 'CafeQey',
        'alamat' => 'Jalan Kopi No. 12, Bandung',
        'nomor_telepon' => '081234567890',
    ]);
});
