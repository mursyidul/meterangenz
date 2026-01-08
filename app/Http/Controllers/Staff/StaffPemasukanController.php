<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Pemasukan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Elibyy\TCPDF\Facades\TCPDF;

class StaffPemasukanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $dariRT = $user->dari_rt;
        $data = Pemasukan::where('dari_rt', $dariRT)->get();

        return $this->sendResponse($data, 'Daftar pemasukan berhasil diambil');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $idUser = $user->id;
        $dariRt = $user->dari_rt;
        $data = $request->validate([
            'id_kegiatan' => 'required|exists:tbl_kegiatan,id',
            'nama' => 'required|string|max:255',
            'nominal' => 'required|numeric',
            'keterangan' => 'nullable|string',
            'tanggal' => 'required|date',
        ]);
        $data['id_user'] = $idUser;
        $data['dari_rt'] = $dariRt;
        $data['status'] = 'Proses';
        $pemasukan = Pemasukan::create($data);

        return $this->sendResponse($pemasukan, 'Pemasukan berhasil ditambahkan');
    }

    public function show($id)
    {
        $pemasukan = Pemasukan::find($id);

        if (!$pemasukan) {
            return $this->sendError('Data tidak ditemukan');
        }
        
        return $this->sendResponse($pemasukan, 'Detail Pemasukan');
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $idUser = $user->id;
        $dariRt = $user->dari_rt;

        // Cari data yang ingin diupdate
        $pemasukan = Pemasukan::where('id', $id)
            ->where('id_user', $idUser)
            ->first();

        if (!$pemasukan) {
            return $this->sendError('Data tidak ditemukan atau tidak boleh diubah', [], 404);
        }

        // Validasi input
        $data = $request->validate([
            'id_kegiatan' => 'required|exists:tbl_kegiatan,id',
            'nama' => 'required|string|max:255',
            'nominal' => 'required|numeric',
            'keterangan' => 'nullable|string',
            'tanggal' => 'required|date',
            'status' => 'nullable|in:Proses,Approve'
        ]);

        // Update data
        $data['id_user'] = $idUser;
        $data['dari_rt'] = $dariRt;

        $pemasukan->update($data);

        return $this->sendResponse($pemasukan, 'Pemasukan berhasil diperbarui');
    }


    public function destroy($id)
    {
        $user = Auth::user();
        $idUser = $user->id;

        // Cari data
        $pemasukan = Pemasukan::where('id', $id)
            ->where('id_user', $idUser)
            ->first();

        if (!$pemasukan) {
            return $this->sendError('Data tidak ditemukan atau tidak boleh dihapus', [], 404);
        }

        // Hapus data
        $pemasukan->delete();

        return $this->sendResponse([], 'Pemasukan berhasil dihapus');
    }

    public function search(Request $request)
    {
        $user = Auth::user();
        $dariRT = $user->dari_rt;

        $query = Pemasukan::where('dari_rt', $dariRT);
        $query->whereBetween('tanggal', [
            $request->start_date,
            $request->end_date
        ]);

        $data = $query->orderBy('tanggal', 'DESC')->get();

        return $this->sendResponse($data, 'Hasil pencarian pemasukan');
    }

    public function downloadPdf(Request $request)
    {
        $user = Auth::user();
        $dariRT = $user->dari_rt;

        $query = Pemasukan::where('dari_rt', $dariRT);

        // Filter tanggal
            $query->whereBetween('tanggal', [
                $request->start_date,
                $request->end_date
            ]);

        $data = $query->orderBy('tanggal', 'DESC')->get();

        // Buat PDF
        $pdf = new TCPDF();
        $pdf->SetCreator('Laravel App');
        $pdf->SetTitle('Laporan Pemasukan');

        $pdf->AddPage();
        $html = "<h3>Laporan Pemasukan</h3>";
        $html .= "<table border='1' cellpadding='4'>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Nominal</th>
                        <th>Keterangan</th>
                        <th>Tanggal</th>
                    </tr>";

        $no = 1;
        foreach ($data as $item) {
            $html .= "
                <tr>
                    <td>{$no}</td>
                    <td>{$item->nama}</td>
                    <td>{$item->nominal}</td>
                    <td>{$item->keteragan}</td>
                    <td>{$item->tanggal}</td>
                </tr>";
            $no++;
        }

        $html .= "</table>";
        $pdf->writeHTML($html, true, false, true, false, '');

        return response($pdf->Output('laporan_pemasukan.pdf', 'S'))
                ->header('Content-Type', 'application/pdf');
    }

}
