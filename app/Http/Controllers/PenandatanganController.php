<?php

namespace App\Http\Controllers;

use App\Models\master_Tender;
use App\Models\DokumenTenderUser;
use Illuminate\Http\Request;

class PenandatanganController extends Controller
{
    // Halaman daftar tender yang menunggu persetujuan penandatangan
    public function index()
    {
        $tenderSiap = master_Tender::where('status_tender', 'Menunggu Persetujuan')->get();
        return view('penandatangan', compact('tenderSiap'));
    }

    // Detail 1 tender
    public function show($id)
    {
        $tender = master_Tender::findOrFail($id);
        $dokumenTerkumpul = DokumenTenderUser::where('tender_id', $id)->get();

        return view('penandatanganShow', compact('tender', 'dokumenTerkumpul'));
    }

    // Aksi ketika penandatangan menyetujui
    public function  approve(Request $request, $id)
    {
        $tender = master_Tender::findOrFail($id);

        // Ubah status jadi Disetujui
        $tender->status_tender = 'Disetujui';
        $tender->save();

        // Setelah disetujui, otomatis pindah ke laporan
        return redirect()->route('laporan.index')->with('success', 'Tender berhasil disetujui dan masuk laporan!');
    }
}
