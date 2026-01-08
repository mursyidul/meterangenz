<?php

namespace App\Http\Controllers\Bumdes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemasukan_bumdes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BumdesPemasukanController extends Controller
{
    public function index()
    {
        $data = Pemasukan_bumdes::get();
        return $this->sendResponse($data, 'Daftar pemasukan berhasil diambil');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'id_kegiatan' => 'required|exists:tbl_kegiatan,id',
            'nama'        => 'required|string|max:255',
            'nominal'     => 'required|numeric',
            'keterangan'  => 'nullable|string',
            'tanggal'     => 'required|date',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data['id_user'] = $user->id;
        $data['status']  = 'Draft';

        // 📸 Upload gambar
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $path = $file->store('pemasukan_bumdes', 'public');
            $data['gambar'] = $path;
        }

        $pemasukan = Pemasukan_bumdes::create($data);

        return $this->sendResponse($pemasukan, 'Pemasukan berhasil ditambahkan');
    }
}
