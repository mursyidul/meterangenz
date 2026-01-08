<?php

namespace App\Http\Controllers\Bumdes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kas;
use Illuminate\Support\Facades\Auth;

class BumdesKasController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // ambil id_role dari user
        $id_role = $user->id_role;
        
        $data = Kas::where('id_role', $id_role)->get();

        return $this->sendResponse($data, 'Daftar kas berhasil diambil');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $idRole = $user->id_role;
        
        $request->validate([
            'id_role'   => 'nullable|integer',
            'dari_rt'   => 'nullable|integer',
        ]);

        // ✅ Perbaikan cek duplikat 
        $cek = KegiatanModel::where('id_role', $idRole)
                            ->where('dari_rt', $request->dari_rt)
                            ->first();

        if ($cek) {
            return $this->sendError('Data sudah ada, harap gunakan yang lain');
        }
        
        $kas = Kas::create([
            'id_role'       => $request->id_role,
            'dari_rt'       => $request->dari_rt,
            'pemasukan'     => '0',
            'pengeluaran'   => '0',
        ]);

        return $this->sendResponse($kas, 'Kas berhasil ditambahkan');
    }
}
