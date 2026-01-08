<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tagihan extends Model
{
    use HasFactory;
    protected $table = 'tbl_tagihan';

    protected $fillable = [
        'id_user',
        'id_role',
        'dari_rt',
        'tagihan_air',
        'tagihan_sampah',
        'pembayaran',
        'keterangan',
        'tanggal',
        'status',
        'harga_air',
        'harga_sampah',
        'total_meteran',
    ];

    // relasi opsional
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'id_role');
    }
}
