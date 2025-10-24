<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;  

class telepon extends Model
{
    use HasFactory;

    protected $table = ['id','nomor','id_pengguna'];
    public $timestamps = true;

    public function pengguna()
    {
        return $this->belongsTo(pengguna::class, 'id_pengguna');
    }
}
