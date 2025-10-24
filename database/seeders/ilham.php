<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ilham extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('data')->insert([
            'nama_lengkap' => 'Ilham Pratama',
            'jenis_kelamin' => 'Laki-laki',
        ]);
        DB::table('data')->insert([
            'nama_lengkap' => 'Ayu Lestari',
            'jenis_kelamin' => 'Perempuan',
        ]);
        DB::table('data')->insert([
            'nama_lengkap' => 'Rina Sari',
            'jenis_kelamin' => 'Perempuan',
        ]);
        DB::table('data')->insert([
            'nama_lengkap' => 'Dedi Kurniawan',
            'jenis_kelamin' => 'Laki-laki',
        ]);
        DB::table('data')->insert([
            'nama_lengkap' => 'Susi Susanti',
            'jenis_kelamin' => 'Perempuan',
        ]);
    }
}
