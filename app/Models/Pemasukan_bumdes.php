<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pemasukan_bumdes extends Model
{
    use HasFactory;
    protected $table = 'tbl_bumdes_pemasukan';

    protected $fillable = [
        'id_user',
        'id_kegiatan',
        'nama',
        'nominal',
        'gambar',
        'keterangan',
        'tanggal',
        'status',
    ];
}
