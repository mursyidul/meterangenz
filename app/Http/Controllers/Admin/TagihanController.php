<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tagihan;
use Illuminate\Support\Facades\Auth;

class TagihanController extends Controller
{
    public function index()
    {
        $data = Tagihan::all();
        return $this->sendResponse($data, 'Daftar tagihan berhasil diambil');
    }
}
