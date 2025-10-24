<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class pengguna extends Model
{
    use HasFactory;

    protected $table = ['id_pengguna','name'];
    public $timestamps = true;

    public function telepon()
    {
        return $this->hasOne(telepon::class,);
    }
    
}
