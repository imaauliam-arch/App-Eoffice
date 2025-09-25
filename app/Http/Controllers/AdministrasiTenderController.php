<?php

namespace App\Http\Controllers;

use App\Models\master_Tender;
use App\Models\master_dokumenTender;
use App\Models\LaporanTender;
use App\Models\DokumenTenderUser;
use Illuminate\Http\Request;

class AdministrasiTenderController extends Controller
{
    public function index()
    {
        $tender = master_Tender::all();
        return view('administrasi', compact('tender'));
    }

    public function show($id)
    {
        $tender = master_Tender::findOrFail($id);

        // Ambil dokumen_terpilih sebagai array
        $dokumenIds = $tender->dokumen_terpilih ?? [];

        // Pastikan menggunakan model MasterDokumenTender (huruf besar M)
        $dokumen = master_dokumenTender::whereIn('id', $dokumenIds)->get();

        return view('administrasiShow', compact('tender','dokumen'));
    }


       public function kumpulkan(Request $request, $id)
{
    $tender = master_Tender::findOrFail($id);

    $files = $request->file('files', []); // ambil semua input file
    $terpenuhi = 0;

    foreach ($files as $dokumenId => $file) {
        if ($file) {
            // simpan file
            $path = $file->store('dokumen_user', 'public');

            // simpan ke tabel user dokumen
            DokumenTenderUser::updateOrCreate(
                [
                    'tender_id'  => $id,
                    'dokumen_id' => $dokumenId,
                ],
                [
                    'file_path' => $path,
                    'status'    => 'terkumpul',
                ]
            );

            $terpenuhi++;
        }
    }

    // hitung ulang syarat terpenuhi
$tender->syarat_terpenuhi = DokumenTenderUser::where('tender_id', $id)->count();

if ($tender->syarat_terpenuhi >= $tender->total_syarat) {
    $tender->status_tender = "Menunggu Persetujuan"; // ubah dari "Dokumen Lengkap"
}

$tender->save();


    return back()->with('success', 'Semua dokumen berhasil dikumpulkan!');
}

public function kirimKePenandatangan($id)
{
    $tender = master_Tender::findOrFail($id);

    if ($tender->status_tender == 'Dokumen Lengkap') {
        $tender->status_tender = 'Menunggu Persetujuan';
        $tender->save();
    }

    return back()->with('success', 'Tender berhasil dikirim ke penandatangan.');
}

  public function checklist($id)
    {
        $tender = master_Tender::findOrFail($id);

        $dokumenIds = is_array($tender->dokumen_terpilih) 
                        ? $tender->dokumen_terpilih 
                        : json_decode($tender->dokumen_terpilih, true);

        $dokumen = master_dokumenTender::whereIn('id', $dokumenIds ?? [])->get();

        return view('checklist', compact('tender', 'dokumen'));
    }


}
