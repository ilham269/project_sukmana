<?php
use App\Http\Controllers\Posts;
use App\Http\Controllers\Teleponcontroller;
use App\Http\Controllers\biodatacontroller;
use App\Http\Controllers\Postscontroller;
use App\Http\Controllers\penggunaController;
use App\Models\siswa;
use app\Http\Controllers\Relasicontroller;

use App\Models\ilham;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {  //nama route get = method
    return view('welcome');
});

Route::get('/about', function () {
    return 'Selamat datang di Laravel';
});
Route::get('/profile', function () {
    return 'Ini adalah halaman profil';
});

Route::get('/biodate', function () {
    return "<center><h1>biodata</h1><br>" .
    "Nama : muhamad ilham<br>" .
    "tanggal lahir : 26-02-2009<br>" .
    "jenis kelamin : Laki-laki<br>" .
    "tempat lahir : Bandung<br>" .
    "alamat : Jl. Raya No. 123<br>" .
    "agama : Islam<br>" .
    "no telpon : 08123456789<br></center>"
    ;
});

Route::get('/biodata2/{nama_lengkap}/{tanggal_lahir}', function ($nama_lengkap, $tanggal_lahir) {
    return "<center><h1>biodata</h1><br>" .
    "Nama : $nama_lengkap<br>" .
    "tanggal lahir : $tanggal_lahir<br>" .
    "</center>";
});

route::get('/latihan1/{bilangan1}/{bilangan2}', function ($bilangan1, $bilangan2) {
    return "<center><h1>Menghitung bilangan</h1><br>" .
    "Bilangan 1 : $bilangan1<br>" .
    "Bilangan 2 : $bilangan2<br>" .
    "Jumlah : " . ($bilangan1 + $bilangan2) . "<br>" ;
});

route::get('persegi/{sisi}', function ($sisi) {
    return "<center><h1>Menghitung Persegi</h1><br>" .
    "Sisi : $sisi<br>" .
    "Luas : " . ($sisi * $sisi) . "<br></center>";
});
route::get('/persegi_panjang/{panjang}/{lebar}', function ($panjang, $lebar) {
    $hasil = $panjang * $lebar;
    return "<center><h1>Menghitung Persegi Panjang</h1><br>" .
    "Panjang : $panjang<br>" .
    "Lebar : $lebar<br>" .
    "Luas : " . $hasil . "<br></center>";
});
route::get('/lingkaran/{jari_jari}', function ($jari_jari) {
    $hasil = 3.14 * $jari_jari * $jari_jari;
    return "<center><h1>Menghitung Lingkaran</h1><br>" .
    "Jari-jari : $jari_jari<br>" .
    "Luas : " . $hasil . "<br></center>";
});
route::get('/segitiga/{alas}/{tinggi}', function ($alas, $tinggi) {
    $hasil = 0.5 * $alas * $tinggi;
    return "<center><h1>Menghitung Segitiga</h1><br>" .
    "Alas : $alas<br>" .
    "Tinggi : $tinggi<br>" .
    "Luas : " . $hasil . "<br></center>";
});
route::get('/assalaam/{nama_pembeli}/{no_telp}/{tanggal_beli}/{jenis}/{menu}/{jumlah}', function ($nama_pembeli, $no_telp, $tanggal_beli, $jenis, $menu, $jumlah) {
    
    $menu_tersedia = true;
 $harga =0;
    if ($jenis == "makanan") {
        if ($menu == "batagor") {
            $harga = 20000;
        } else if ($menu == "pentol") {
            $harga = 15000;
        } else if ($menu == "seblak") {
            $harga = 10000;
        } else {
            $menu_tersedia = false;
        }
    } else if ($jenis == "minuman") {
        if ($menu == "Jus") {
            $harga = 10000;
        } else if ($menu == "thai tea") {
            $harga = 15000;
        } else if ($menu == "kopi") {
            $harga = 5000;
        } else {
            $menu_tersedia = false;
        }
    } else {
        echo "<center>Jenis tidak tersedia</center>";
    }

    

    $total = $harga * $jumlah;
    $diskon = ($total >= 50000) ? ($total * 0.10) : 0;
    $total_bayar = $total - $diskon;

    return "<center><h1>Assalaamualaikum</h1><br>" .
        "Nama Pembeli : $nama_pembeli<br>" .
        "No Telepon : $no_telp<br>" .
        "Tanggal Beli : $tanggal_beli<br>" .
        "Jenis : $jenis<br>" .
        "Menu : $menu<br>" .
        "Jumlah : $jumlah<br>" .
        "Total Bayar : $total<br>" .
        "Diskon : $diskon<br>" .
        "Total Akhir : $total_bayar<br></center>";
});
 

Route::get('tampilan', function () {

    $siswa = ['ilham', 'budi', 'ani', 'siti', 'dina'];

    return view('tampilan' , compact('siswa'));
});


// Route::get('post', [posts::class, 'tampilkan']);

Route::get('siswa', function () {
    
    $siswa = siswa::all();

   return view('tampilansiswa' , compact('siswa'));

});

// Route::get('biodatas', [biodatas::class, 'menampillkan']);


Route::get('ilham', function () {

    $ilhams = ilham::all();

   return view('ilham' , compact('ilhams'));

});

Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('posts', Postscontroller::class);
Route::resource('biodata', biodatacontroller::class);
Route::resource('pengguna', penggunaController::class);
Route::resource('telepon', Teleponcontroller::class);

  