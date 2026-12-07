<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller 
{
    public function beranda()
    {
        return view('user.home');
    }
    public function katalogTugas()
    {
        return view('user.tugas.katalog');
    }
}