<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KegiatanModel extends Model
{
    use HasFactory;

    protected $table = 'tbl_kegiatan';
    protected $fillable = [
        'id_role',
        'nama',
        'id_user',
        'status',
        'keterangan',
        'created_at',
        'updated_at',
    ];
}
