<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'nama' => 'CafeQey',
            'alamat' => 'Jl. Raya No. 123, Kota ABC',
            'nomor_telepon' => '081234567890',
        ];
        return view('home') -> with($data);
    }
}
