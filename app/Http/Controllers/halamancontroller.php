<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class halamancontroller extends Controller
{
    public function index()
    {
        $deskripsi = "ini adalah halaman home";
        return view('welcome2', compact('deskripsi'));
    }
}
