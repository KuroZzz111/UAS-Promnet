<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\Kategori;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTugas    = Tugas::count();
        $tugasAktif    = Tugas::whereDate('deadline', '>=', today())->count();
        $tugasTerlewat = Tugas::whereDate('deadline', '<', today())->count();
        $totalKategori = Kategori::count();

        $tugasMendatang = Tugas::with('kategori')
            ->whereDate('deadline', '>=', today())
            ->orderBy('deadline', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalTugas',
            'tugasAktif',
            'tugasTerlewat',
            'totalKategori',
            'tugasMendatang'
        ));
    }
}