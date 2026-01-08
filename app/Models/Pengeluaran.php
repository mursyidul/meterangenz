<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    use HasFactory;
    protected $table = 'tbl_pengeluaran';

    protected $fillable = [
        'id_user',
        'id_bagian',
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
