<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class peminjaman extends Model
{
    protected $fillable = [
        'nama_peminjaman',
        'tanggal_peminjaman'
    ];
}
