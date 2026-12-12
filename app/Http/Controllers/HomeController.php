<?php

namespace App\Http\Controllers;

use App\Models\Tugas;

class HomeController extends Controller
{
    public function beranda()
    {
        return view('user.home');
    }

    public function katalogTugas()
    {
        // Tugas terbaru tampil paling atas
        $tugas = Tugas::with('kategori')->latest()->get();

        return view('user.tugas.katalog', compact('tugas'));
    }
}
