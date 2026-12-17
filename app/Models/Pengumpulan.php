<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumpulan extends Model
{
   protected $fillable = [
        'tugas_id',
        'user_id',
        'file_path',
        'nama_file_tampil',
    ];
}
