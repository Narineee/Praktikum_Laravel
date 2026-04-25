<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $data_barang = [
            ['nama' => 'Laptop', 'stok' => 10],
            ['nama' => 'Mouse', 'stok' => 5],
            ['nama' => 'Keyboard', 'stok' => 0]
        ];
        return view ('barang.index', compact('data_barang'));
    }
    public function detail($nama)
    {
        return view('barang.detail', compact('nama'));
    }
}
