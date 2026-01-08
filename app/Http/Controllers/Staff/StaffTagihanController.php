<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Tagihan;
use Illuminate\Support\Facades\Auth;

class StaffTagihanController extends Controller
{
    public function norumah()
    {
        $user = Auth::user();
        $dariRT = $user->dari_rt;

        $data = User::where('dari_rt', $dariRT)
                        ->where('status', 'aktif')
                        ->get();

        return $this->sendResponse($data, 'Hasil pencarian no rumah');
    }

    public function detail_norumah($id_user)
    {
        $tanggalSekarang = now();

        // Ambil bulan dan tahun dua bulan terakhir
        $bulanLalu = $tanggalSekarang->copy()->subMonth()->format('m');
        $bulanDuaLalu = $tanggalSekarang->copy()->subMonths(2)->format('m');
        $tahunSekarang = $tanggalSekarang->format('Y');

        // Ambil data tagihan gabung dengan tabel user
        $tagihan = DB::table('tagihan')
            ->join('users', 'users.id', '=', 'tagihan.id_user')
            ->where('tagihan.id_user', $id_user)
            ->whereIn(DB::raw('MONTH(tagihan.tanggal)'), [$bulanDuaLalu, $bulanLalu])
            ->whereYear('tagihan.tanggal', $tahunSekarang)
            ->orderBy('tagihan.tanggal', 'asc')
            ->get([
                'tagihan.id',
                'users.id as id_user',
                'users.id_role',
                'users.name',
                'users.no_rumah',
                'tagihan.tanggal',
                'tagihan.total_meteran',
                'tagihan.harga_air',
                'tagihan.harga_sampah'
            ]);

        // Jika data tidak ditemukan
        if ($tagihan->isEmpty()) {
            $bulanNama1 = \Carbon\Carbon::create()->month($bulanDuaLalu)->translatedFormat('F');
            $bulanNama2 = \Carbon\Carbon::create()->month($bulanLalu)->translatedFormat('F');

            return response()->json([
                'success' => false,
                'message' => "Tidak ada tagihan untuk nomor rumah {$no_rumah} pada bulan $bulanNama1 dan $bulanNama2 $tahunSekarang"
            ], 404);
        }

        // Jika data ditemukan
        $bulanNama1 = \Carbon\Carbon::create()->month($bulanDuaLalu)->translatedFormat('F');
        $bulanNama2 = \Carbon\Carbon::create()->month($bulanLalu)->translatedFormat('F');

        return response()->json([
            'success' => true,
            'message' => "Tagihan 2 bulan terakhir ($bulanNama1 & $bulanNama2 $tahunSekarang)",
            'data' => $tagihan
        ], 200);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $dariRt = $user->dari_rt;

        $data = $request->validate([
            'tagihan_air'       => 'required|numeric',
            'tagihan_sampah'    => 'required|numeric',
            'pembayaran'        => 'required|numeric',
            'tanggal'           => 'required|date',
            'harga_air'         => 'required|numeric',
            'harga_sampah'      => 'required|numeric',
            'total_meteran'     => 'required|numeric',
            'keterangan'        => 'nullable|string',
        ]);

        $data['dari_rt'] = $dariRt;

        // Hitung total tagihan
        $totalTagihan = $data['tagihan_air'] + $data['tagihan_sampah'];

        // Tentukan status
        if ($data['pembayaran'] >= $totalTagihan) {
            $data['status'] = 'lunas';
        } else {
            $data['status'] = 'belum lunas';
        }

        // Simpan ke database
        $tagihan = Tagihan::create($data);

        return $this->sendResponse($tagihan, 'Tagihan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $tagihan = Tagihan::find($id);

        if (!$tagihan) {
            return $this->sendError('Data tagihan tidak ditemukan', [], 404);
        }

        return $this->sendResponse($tagihan, 'Data tagihan berhasil diambil');
    }


    public function update(Request $request, $id)
    {
        $tagihan = Tagihan::find($id);

        if (!$tagihan) {
            return $this->sendError('Data tagihan tidak ditemukan', [], 404);
        }

        $data = $request->validate([
            'tagihan_air'       => 'required|numeric',
            'tagihan_sampah'    => 'required|numeric',
            'pembayaran'        => 'required|numeric',
            'tanggal'           => 'required|date',
            'harga_air'         => 'required|numeric',
            'harga_sampah'      => 'required|numeric',
            'total_meteran'     => 'required|numeric',
            'keterangan'        => 'nullable|string',
        ]);

        // Hitung ulang total tagihan
        $totalTagihan = $data['tagihan_air'] + $data['tagihan_sampah'];

        // Update status otomatis
        $data['status'] = $data['pembayaran'] >= $totalTagihan ? 'lunas' : 'belum lunas';

        $tagihan->update($data);

        return $this->sendResponse($tagihan, 'Tagihan berhasil diperbarui');
    }

}
