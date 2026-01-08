<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\KegiatanModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffKegiatanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $dariRt = $user->dari_rt;
        $data = KegiatanModel::where('id_user', $dariRt)->get();

        return $this->sendResponse($data, 'Daftar kegiatan berhasil diambil');
    }

}
