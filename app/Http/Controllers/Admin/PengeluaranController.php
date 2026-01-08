<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengeluaran;
use Illuminate\Support\Facades\Auth;

class PengeluaranController extends Controller
{
    public function index()
    {
        $data = Pengeluaran::all();
        return $this->sendResponse($data, 'Daftar pengeluaran berhasil diambil');
    }
}
