<?php

namespace App\Http\Controllers;

use App\Models\MasterPengguna;
use App\Models\master_jenisSurat;
use App\Models\master_tujuanSurat;
use App\Models\master_Tender;
use App\Models\proyek;
use App\Models\master_dokumenTender;
use App\Models\master_formatNomorSurat;

class masterController extends Controller
{
    public function index()
    {
        $pengguna = MasterPengguna::all();
        $jenisSurat = master_jenisSurat::all();
        $tujuanSurat = master_tujuanSurat::all();
        $tender = master_Tender::all();
        $proyek = proyek::all();
        $dokumen = master_dokumenTender::all();
        $format = master_formatNomorSurat::all();

        return view('master', compact(
            'pengguna',
            'jenisSurat',
            'tujuanSurat',
            'tender',
            'proyek',
            'dokumen',
            'format'
        ));
    }
}
