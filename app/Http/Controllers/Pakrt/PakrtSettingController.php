<?php

namespace App\Http\Controllers\Pakrt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SettingModel;

class PakrtSettingController extends Controller
{
    public function index()
    {
        
        $data = SettingModel::all();

        return $this->sendResponse($data, 'Daftar setting berhasil diambil');
    }

    public function store(Request $request)
    {

        // ✅ Validasi hanya rule, bukan nilai!
        $request->validate([
            'nama' => 'required|string',
            'nominal' => 'required|numeric',
        ]);

        // ✅ Perbaikan cek duplikat 
        $cek = SettingModel::where('nama', $request->nama)
                            ->first();

        if ($cek) {
            return $this->sendError('Data sudah ada, harap gunakan yang lain');
        }

        // ✅ Simpan dengan menambahkan id_user & id_role dari Auth
        $setting = SettingModel::create([
            'nama'    => $request->nama,
            'nominal' => $request->nominal,
            'status'  => 'Aktif',
        ]);

        return $this->sendResponse($setting, 'Setting berhasil ditambahkan');
    }

    public function show($id)
    {
        $setting = SettingModel::find($id);

        if (!$setting) {
            return $this->sendError('Data tidak ditemukan');
        }
        
        return $this->sendResponse($setting, 'Detail setting');
    }

    public function update(Request $request, $id)
    {
        $setting = SettingModel::find($id);

        if (!$setting) {
            return $this->sendError('Data tidak ditemukan');
        }

        // ✅ Validasi hanya rule, bukan nilai
        $request->validate([
            'nama'      => 'required|string',
            'nominal'   => 'required|numeric',
            'status'    => 'required|in:Aktif,Tidak Aktif',
        ]);

        // ✅ Duplikat 
        $cek = SettingModel::where('nama', $request->nama)
            ->where('id', '!=', $id)
            ->first();

        if ($cek) {
            return $this->sendError('Data sudah ada, harap gunakan yang lain');
        }

        // ✅ Update aman → tidak pakai request->all() (bisa dimanipulasi user)
        $seting->update([
            'nama'    => $request->nama,
            'nominal'    => $request->nominal,
            'status'  => $request->status,
        ]);

        return $this->sendResponse($seting, 'Setting berhasil diperbarui');
    }

    public function destroy($id)
    {
        $setting = SettingModel::find($id);

        if (!$setting) {
            return $this->sendError('Data tidak ditemukan');
        }

        $setting->delete();
        return $this->sendResponse([], 'Data berhasil dihapus');
    }
}
