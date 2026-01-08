<?php

namespace App\Http\Controllers\Pakrt;

use App\Http\Controllers\Controller;
use App\Models\KegiatanModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PakrtKegiatanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // ambil id_role dari user
        $idUser = $user->id;
        
        $data = KegiatanModel::where('id_user', $idUser)->get();

        return $this->sendResponse($data, 'Daftar kegiatan berhasil diambil');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $idUser = $user->id;
        $idRole = $user->id_role;

        // ✅ Validasi hanya rule, bukan nilai!
        $request->validate([
            'nama' => 'required|string',
        ]);

        // ✅ Perbaikan cek duplikat 
        $cek = KegiatanModel::where('id_user', $idUser)
                            ->where('nama', $request->nama)
                            ->first();

        if ($cek) {
            return $this->sendError('Data sudah ada, harap gunakan yang lain');
        }

        // ✅ Simpan dengan menambahkan id_user & id_role dari Auth
        $kegiatan = KegiatanModel::create([
            'nama'    => $request->nama,
            'status'  => 'Aktif',
            'id_user' => $idUser,
            'id_role' => $idRole,
        ]);

        return $this->sendResponse($kegiatan, 'Kegiatan berhasil ditambahkan');
    }

    public function show($id)
    {
        $kegiatan = KegiatanModel::find($id);

        if (!$kegiatan) {
            return $this->sendError('Data tidak ditemukan');
        }
        
        return $this->sendResponse($kegiatan, 'Detail Kegiatan');
    }

    public function update(Request $request, $id)
    {
        $kegiatan = KegiatanModel::find($id);

        if (!$kegiatan) {
            return $this->sendError('Data tidak ditemukan');
        }

        $user = Auth::user();
        $idUser = $user->id;
        $idRole = $user->id_role;

        // ✅ Validasi hanya rule, bukan nilai
        $request->validate([
            'nama' => 'required|string',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        // ✅ Duplikat 
        $cek = KegiatanModel::where('id_user', $idUser)
            ->where('nama', $request->nama)
            ->where('id', '!=', $id)
            ->first();

        if ($cek) {
            return $this->sendError('Data sudah ada, harap gunakan yang lain');
        }

        // ✅ Update aman → tidak pakai request->all() (bisa dimanipulasi user)
        $kegiatan->update([
            'nama'    => $request->nama,
            'status'  => $request->status,
            'id_user' => $idUser, // siapa yang edit
            'id_role' => $idRole, // role user yg edit
        ]);

        return $this->sendResponse($kegiatan, 'Kegiatan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $kegiatan = KegiatanModel::find($id);

        if (!$kegiatan) {
            return $this->sendError('Data tidak ditemukan');
        }

        $kegiatan->delete();
        return $this->sendResponse([], 'Data berhasil dihapus');
    }
}
