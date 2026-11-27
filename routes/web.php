<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
// use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;
// use Symfony\Component\HttpKernel\Controller\ContainerControllerResolver;

    Route::get('/', function () {
        return view('welcome');
    });

    Route::get('/frontend/home', function () {
        return view('/frontend/home');
    })->name('home');

    Route::get('/frontend/index', [MahasiswaController::class, 'index']);

    Route::get('/salam/{name}', function ($name){
        return 'Hallo Saya '. $name;

    });

    // Middleware Auth
    Route::get('/dashboard', function(){
        return 'Dashboard';
    })->middleware('auth');

    Route::get('/login', function(){ 
    return 'Silahkan Login Terlebih Dahulu';
    })->name('login');

    // METHOD POST
    Route::post('/simpan', function (Request $request){
        $request->validate([
            'name' => 'required|min:3',
        ]);
        return 'Nama Berhasil Disimpan : '. $request->name;
    });

    Route::get('/frontend/form', function(){
        return view('/frontend/form');
    })->name('form');

    Route::get('/session', function()
    {
        session(['name' => 'Noval']);
        return 'Nama Dalam Session : '. session('name');    
        });

    Route::get('/test', function () {
        return 'Hallo Nama Saya Noval';
    });

    // ROUTE LATIHAN 1
    Route::get('/latihan1/home', function(){
        return view('/latihan1/home');
    })->name('home');

    Route::get('/latihan1/beranda', function(){
        return view('/latihan1/beranda');
    })->name('beranda');

    // ROUTE LATIHAN 1
    Route::get('/latihan1/Profile', function(){
        return view('/latihan1/Profile');
    })->name('profile');

    // PERSENTASE NILAI
    Route::get('/nilai', function(){
        $nilai = collect([
            ['nama' => 'Andi', 'nilai' => 80],
            ['nama' => 'Buci', 'nilai' => 65],
            ['nama' => 'Citra', 'nilai' => 90],
            ['nama' => 'Dina', 'nilai' => 70],
        ]);

        $lulus = $nilai->filter(function ($mhs) {
            return $mhs['nilai']>=90;
        });

        return $lulus->values()->toJson();
    });

    // SIMPAN FILE
    Route::get('/simpan-file', function(){
        Storage::disk('local')->put(
            'data-mahasiswa.txt',
            'Nama : Noval Ardiansyah, Nim : 312500011, Prodi : TRPL'
        );
        return 'File Berhasil Disimpan';
    });

    Route::get('/baca-file', function(){
        $isi = Storage::disk('local')->get('data-mahasiswa.txt',);

        $hasil = str_replace(',', '<br>', $isi);
        return $hasil;
    });

    Route::get('/informasi', function(){
        $nama = 'Noval Ardiansyah';

        return 'Halo '. $nama.
        '. Waktu Akses : ' . now();
    });

    Route::get('/api-post', function(){
        $response = Http::get(
            'https://jsonplaceholder.typicode.com/posts/1'
        );

        if($response->successful()){
            $data = $response->json();

            return response()->json([
                'judul' => $data['title'],
                'isi' => $data['body']
            ]);
        }

        return response()->json([
            'pesan' => 'Gagal Mengambil Data API'
        ], 502);
    });


    Route::get('api-post', function () {
        $response = Http::get(
            'https://jsonplaceholder.typicode.com/posts/1'
        );

        if ($response->successful()) {
            $data = $response->json();

            return view('frontend.api-post', [
                'judul' => 'Judul Berita Dalam Bahasa Indonesia',
                'isi' => 'Ini Adalah Isi Konten Yang Sudah Diubah Ke Bahasa Indonesia'
            ]);
        }

        return response()->json([
            'pesan' => 'Gagal Mengambil Data API'
        ], 502);
    });

    // latihan tanggal 20/november/2026
    // Route::get('mahasiswa', function () {
    //     $mahasiswa = DB::table('mahasiswa')->get();
    //     return view('mahasiswa.index', compact('mahasiswa'));
    // });

    // latihan tanggal 27/november/2026
    // MENGGUNAKAN SELECT
    // Route::get('mahasiswa', function () {
    //     $mahasiswa = DB::table('mahasiswa')
    //     ->select('nim', 'nama', 'prodi')
    //     ->get();
    //     return view('mahasiswa.index', compact('mahasiswa'));
    // });

    // MENGGUNAKAN WHERE
    // Route::get('mahasiswa', function () {
    //     $mahasiswa = DB::table('mahasiswa')
    //     ->where('nim', '2601001')
    //     ->get();
    //     return view('mahasiswa.index', compact('mahasiswa'));
    // });

    // MENGGUNAKAN OrderBy (asc dan desc)
    //  Route::get('mahasiswa', function () {
    //     $mahasiswa = DB::table('mahasiswa')
    //     ->orderBy('nama', 'asc')
    //     ->get();
    //     return view('mahasiswa.index', compact('mahasiswa'));
    // });

    // Route::get('mahasiswa', function () {
    //     $mahasiswa = DB::table('mahasiswa')
    //     ->orderBy('nim', 'desc')
    //     ->get();
    //     return view('mahasiswa.index', compact('mahasiswa'));
    // });

    // MENGGUNAKAN OrderBy Pagination
    Route::get('mahasiswa', function () {
        $mahasiswa = DB::table('mahasiswa')
        ->orderBy('nim', 'desc')
        ->paginate(5);
        return view('mahasiswa.index', compact('mahasiswa'));
    });