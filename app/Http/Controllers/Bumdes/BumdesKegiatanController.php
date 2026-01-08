<?php

namespace App\Http\Controllers\Bumdes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KegiatanModel;
use Illuminate\Support\Facades\Auth;

class BumdesKegiatanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // ambil id_role dari user
        $id_role = $user->id_role;
        
        $data = KegiatanModel::where('id_role', $id_role)->where('status', 'Aktif')->get();

        return $this->sendResponse($data, 'Daftar kegiatan berhasil diambil');
    }

    
    public function store(Request $request)
    {
        $user = Auth::user();
        $idRole = $user->id_role;

        // ✅ Validasi hanya rule, bukan nilai!
        $request->validate([
            'nama' => 'required|string',
        ]);

        // ✅ Perbaikan cek duplikat 
        $cek = KegiatanModel::where('id_role', $idRole)
                            ->where('nama', $request->nama)
                            ->first();

        if ($cek) {
            return $this->sendError('Data sudah ada, harap gunakan yang lain');
        }

        // ✅ Simpan dengan menambahkan id_user & id_role dari Auth
        $kegiatan = KegiatanModel::create([
            'nama'    => $request->nama,
            'status'  => 'Aktif',
            'id_user' => '0',
            'id_role' => $idRole,
        ]);

        return $this->sendResponse($kegiatan, 'Kegiatan berhasil ditambahkan');
    }

    public function destroy($id)
    {
        $kegiatan = KegiatanModel::find($id);

        if (!$kegiatan) {
            return $this->sendError('Data tidak ditemukan');
        }

        $kegiatan->status = 'Tidak Aktif';
        $kegiatan->save();

        return $this->sendResponse([], 'Data berhasil dihapus');
    }
}
