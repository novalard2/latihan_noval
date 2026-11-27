<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mahasiswa')->insert([
            [
                'nim' => '2601009',
                'nama' => 'Alexsa',
                'email' => 'alexsa@gmail.com',
                'prodi' => 'Pendidikan Profesi Bidan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nim' => '2601010',
                'nama' => 'Cristiano Ronaldo',
                'email' => 'cr7@gmail.com',
                'prodi' => 'D4 Keperawatan Anestesiolog',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nim' => '2601011',
                'nama' => 'Amirul',
                'email' => 'amirul@gmail.com',
                'prodi' => 'D3 Kebidanan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
