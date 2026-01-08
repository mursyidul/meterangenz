<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pemasukan extends Model
{
    use HasFactory;
    protected $table = 'tbl_pemasukan';

    protected $fillable = [
        'id_user',
        'dari_rt',
        'id_kegiatan',
        'nama',
        'nominal',
        'keterangan',
        'tanggal',
        'status',
    ];

    // relasi opsional
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'id_kegiatan');
    }
}
