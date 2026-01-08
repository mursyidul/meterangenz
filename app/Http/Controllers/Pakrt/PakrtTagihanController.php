<?php

namespace App\Http\Controllers\Pakrt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tagihan;
use Illuminate\Support\Facades\Auth;

class PakrtTagihanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // ambil id_role dari user
        $id_user = $user->id;
        $data = Tagihan::where('id_bagian', $id_user)->get();
        return $this->sendResponse($data, 'Daftar tagihan berhasil diambil');
    }
}
