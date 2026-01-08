<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengeluaran;
use Elibyy\TCPDF\Facades\TCPDF;

class StaffPengeluaranController extends Controller
{
     public function index()
    {
        $user = Auth::user();
        $idUser = $user->id;
        $data = Pengeluaran::where('id_user', $idUser)->get();

        return $this->sendResponse($data, 'Daftar pengeluaran berhasil diambil');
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
        $pengeluaran = Pengeluaran::create($data);

        return $this->sendResponse($pengeluaran, 'Pengeluaran berhasil ditambahkan');
    }

    public function show($id)
    {
        $pengeluaran = Pengeluaran::find($id);

        if (!$pengeluaran) {
            return $this->sendError('Data tidak ditemukan');
        }
        
        return $this->sendResponse($pengeluaran, 'Detail Pengeluaran');
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $idUser = $user->id;
        $dariRt = $user->dari_rt;

        // Cari data yang ingin diupdate
        $pengeluaran = Pengeluaran::where('id', $id)
            ->where('id_user', $idUser)
            ->first();

        if (!$pengeluaran) {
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

        $pengeluaran->update($data);

        return $this->sendResponse($pengeluaran, 'Pengeluaran berhasil diperbarui');
    }


    public function destroy($id)
    {
        $user = Auth::user();
        $idUser = $user->id;

        // Cari data
        $pengeluaran = Pengeluaran::where('id', $id)
            ->where('id_user', $idUser)
            ->first();

        if (!$pengeluaran) {
            return $this->sendError('Data tidak ditemukan atau tidak boleh dihapus', [], 404);
        }

        // Hapus data
        $pengeluaran->delete();

        return $this->sendResponse([], 'Pengeluaran berhasil dihapus');
    }

    public function search(Request $request)
    {
        $user = Auth::user();
        $dariRT = $user->dari_rt;

        $query = Pengeluaran::where('dari_rt', $dariRT);
        $query->whereBetween('tanggal', [
            $request->start_date,
            $request->end_date
        ]);

        $data = $query->orderBy('tanggal', 'DESC')->get();

        return $this->sendResponse($data, 'Hasil pencarian pengeluaran');
    }

    public function downloadPdf(Request $request)
    {
        $user = Auth::user();
        $dariRT = $user->dari_rt;

        $query = Pengeluaran::where('dari_rt', $dariRT);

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
