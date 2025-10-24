<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('siswas')->insert([
            [
                'nama_lengkap' => 'Ahmad fadilah',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2005-05-15',
                'kelas' => '10A',
            ],
            [
                'nama_lengkap' => 'rava andrea',
                'jenis_kelamin' => 'laki-laki',
                'tanggallahir' =>  '2006-08-22',
                'kelas' => '10B',
            ],
            [
                'nama_lengkap' => 'Budi andrea',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2005-12-10',
                'kelas' => '10A',
            ],
            [
                'nama_lengkap' => 'Dewi agustina',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_lahir' => '2006-03-30',
                'kelas' => '10C',
            ],
            [
                'nama_lengkap' => 'Fajar putra',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2006-11-05',
                'kelas' => '10B',
            ],
        ]);
    }
}
