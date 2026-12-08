<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda()
    {
        return view('frontend.beranda');
    }

    public function profil()
    {
        return view('frontend.profil');
    }

    public function layanan()
    {
        return view('frontend.layanan');
    }

    public function fasilitas()
    {
        return view('frontend.fasilitas');
    }

    public function biaya()
    {
        return view('frontend.biaya');
    }

    public function galeri()
    {
        return view('frontend.galeri');
    }

    public function kontak()
    {
        return view('frontend.kontak');
    }
}