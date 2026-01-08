<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KegiatanModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KegiatanController extends Controller
{
    public function index()
    {
        $data = KegiatanModel::all();
        return $this->sendResponse($data, 'Daftar kegiatan berhasil diambil');
    }
}
