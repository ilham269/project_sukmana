<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ilham extends Model
{
    protected $table = 'data';
    protected $fillable = ['nama_lengkap', 'jenis_kelamin'];
}
