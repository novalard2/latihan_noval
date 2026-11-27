<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $name = 'Noval';
        $nim = '312500011';
        $prodi = 'Rekayasa Perangkat Lunak';

        return view('frontend.index', compact(
        'name',
        'nim',
        'prodi'));
    }
}
