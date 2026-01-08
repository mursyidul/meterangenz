<?php

namespace App\Http\Controllers\Pakrt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengeluaran;
use Illuminate\Support\Facades\Auth;

class PakrtPengeluaranController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // ambil id_role dari user
        $id_user = $user->id;
        $data = Pengeluaran::where('dari_rt', $id_user)->get();
        return $this->sendResponse($data, 'Daftar pengeluaran berhasil diambil');
    }

    public function approve($id)
    {
        $user = Auth::user();

        // Cek apakah user punya role/level yang berhak approve
        if ($user->id_role !== 2 ) {
            return $this->sendError('Anda tidak memiliki akses untuk approve', [], 403);
        }

        $pengeluaran = Pengeluaran::find($id);

        if (!$pengeluaran) {
            return $this->sendError('Data pengeluaran tidak ditemukan', [], 404);
        }

        // Update status menjadi Disetujui
        $pengeluaran->status = 'Approve';
        $pengeluaran->save();

        return $this->sendResponse($pengeluaran, 'Pengeluaran berhasil disetujui');
    }
}
