<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemasukan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PemasukanController extends Controller
{
    public function index()
    {
        $data = Pemasukan::all();
        return $this->sendResponse($data, 'Daftar pemasukan berhasil diambil');
    }
}
