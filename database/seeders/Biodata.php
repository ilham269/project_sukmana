<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Biodata extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('biodatas')->insert([
            'nama_lengkap' => 'John Doe',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '1990-01-01',
            'tempat_lahir' => 'Jakarta',
            'agama' => 'Islam',
            'alamat' => 'Jl. Merdeka No. 1, Jakarta',
            'no_hp' => '081234567890',
            'email' => 'johndoe@gmail.com',
        ]); 
        DB::table('biodatas')->insert([
            'nama_lengkap' => 'Jane Smith',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '1992-02-02',
            'tempat_lahir' => 'Bandung',
            'agama' => 'Kristen',
            'alamat' => 'Jl. Sudirman No. 2, Bandung',
            'no_hp' => '082345678901',
            'email' => 'janesmith@gmail.com',
        ]);
        DB::table('biodatas')->insert([
            'nama_lengkap' => 'Ahmad Fauzi',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '1988-03-03',
            'tempat_lahir' => 'Surabaya',
            'agama' => 'Islam',
            'alamat' => 'Jl. Diponegoro No. 3, Surabaya',
            'no_hp' => '083456789012',
            'email' => 'ahmadfauzi@gmail.com',
        ]);
        DB::table('biodatas')->insert([
            'nama_lengkap' => 'Siti Aminah',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '1995-04-04',
            'tempat_lahir' => 'Yogyakarta',
            'agama' => 'Hindu',
            'alamat' => 'Jl. Malioboro No. 4, Yogyakarta',
            'no_hp' => '084567890123',
            'email' => 'sitiaminah@gmail.com',
        ]);
        DB::table('biodatas')->insert([
            'nama_lengkap' => 'Budi Santoso',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '1991-05-05',
            'tempat_lahir' => 'Medan',
            'agama' => 'Buddha',
            'alamat' => 'Jl. Gatot Subroto No. 5, Medan',
            'no_hp' => '085678901234',
            'email' => 'budisantoso@gmail.com',
        ]);
        DB::table('biodatas')->insert([
            'nama_lengkap' => 'Lisa Marlina',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '1993-06-06',
            'tempat_lahir' => 'Semarang',
            'agama' => 'Katolik',
            'alamat' => 'Jl. Pandanaran No. 6, Semarang',
            'no_hp' => '086789012345',
            'email' => 'lisamarlina@gmail.com',
        ]);
        DB::table('biodatas')->insert([
            'nama_lengkap' => 'Rina Kusuma',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '1994-07-07',
            'tempat_lahir' => 'Malang',
            'agama' => 'Islam',
            'alamat' => 'Jl. Ijen No. 7, Malang',
            'no_hp' => '087890123456',
            'email' => 'rinakusuma@gmail.com',
        ]);
        DB::table('biodatas')->insert([
            'nama_lengkap' => 'Andi Wijaya',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '1989-08-08',
            'tempat_lahir' => 'Palembang',
            'agama' => 'Kristen',
            'alamat' => 'Jl. Jendral Sudirman No. 8, Palembang',
            'no_hp' => '088901234567',
            'email' => 'andiwijaya@gmail.com',
        ]);
        DB::table('biodatas')->insert([
            'nama_lengkap' => 'Dewi Lestari',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '1996-09-09',
            'tempat_lahir' => 'Bogor',
            'agama' => 'Islam',
            'alamat' => 'Jl. Pajajaran No. 9, Bogor',
            'no_hp' => '089012345678',
            'email' => 'dewilestari@gmail.com',
        ]);
        DB::table('biodatas')->insert([
            'nama_lengkap' => 'Tommy Pratama',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '1990-10-10',
            'tempat_lahir' => 'Depok',
            'agama' => 'Hindu',
            'alamat' => 'Jl. Margonda No. 10, Depok',
            'no_hp' => '080123456789',
            'email' => 'tommypratama@gmail.com',
        ]);
    }
}
