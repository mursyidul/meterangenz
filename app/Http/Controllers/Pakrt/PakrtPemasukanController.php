<?php

namespace App\Http\Controllers\Pakrt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemasukan;
use Illuminate\Support\Facades\Auth;

class PakrtPemasukanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // ambil id_role dari user
        $id_user = $user->id;
        $data = Pemasukan::where('dari_rt', $id_user)->get();
        return $this->sendResponse($data, 'Daftar pemasukan berhasil diambil');
    }

    public function approve($id)
    {
        $user = Auth::user();

        // Cek apakah user punya role/level yang berhak approve
        if ($user->id_role !== 2 ) {
            return $this->sendError('Anda tidak memiliki akses untuk approve', [], 403);
        }

        $pemasukan = Pemasukan::find($id);

        if (!$pemasukan) {
            return $this->sendError('Data pemasukan tidak ditemukan', [], 404);
        }

        // Update status menjadi Disetujui
        $pemasukan->status = 'Approve';
        $pemasukan->save();

        return $this->sendResponse($pemasukan, 'Pemasukan berhasil disetujui');
    }


}
