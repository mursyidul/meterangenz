<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kas extends Model
{
    use HasFactory;

    protected $table = 'tbl_kas';
    protected $fillable = [
        'id_role',
        'dari_rt',
        'pemasukan',
        'pengeluaran',
        'created_at',
        'updated_at',
    ];
}
