<?php

namespace App\Http\Controllers;

use App\Models\master_Tender;
use App\Models\proyek;
use App\Models\master_dokumenTender;
use Illuminate\Http\Request;

class masterTenderController extends Controller
{
     public function index(Request $request)
{
    $query = master_Tender::query();

    // filter status
    if ($request->has('status_proyek') && $request->status_proyek != '') {
        $query->where('status_tender', $request->status_proyek);
    }

    // filter client
    if ($request->has('klien') && $request->klien != '') {
        $query->where('klien', $request->klien);
    }

    $masterTender = $query->orderBy('created_at', 'asc')->paginate(10);

    // ambil distinct status & klien
    $statuses = proyek::select('status_proyek')->distinct()->pluck('status_proyek');
    $clients  = master_Tender::select('klien')->distinct()->pluck('klien');

    return view('monitoring', compact('masterTender', 'statuses', 'clients'));
}

    public function create()
    {
        // Ambil master data dari tabel proyek
        $jenisProyek = proyek::select('jenis_proyek')->distinct()->pluck('jenis_proyek');
        $statusProyek = proyek::select('status_proyek')->distinct()->pluck('status_proyek');

        return view('tmbahProyek', compact('jenisProyek', 'statusProyek'));
    }

    public function detail($id)
    {
        $masterTender = master_Tender::findOrFail($id); // kalau ga ketemu, error 404 otomatis
        return view('monitoring_detail', compact('masterTender'));
    }

    public function edit($id)
    {
        $masterTender = master_Tender::findOrFail($id);
        $masterDokumenTender = master_dokumenTender::orderBy('created_at', 'asc')->get();
        

        return view('monitoring_edit', compact('masterTender', 'masterDokumenTender'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama_tender'  => 'required|string|max:255',
            'klien' => 'required|string|max:255',
            'lokasi_tender' => 'required|string|max:255',
            'jenis_tender' => 'required|string|max:255',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'status_tender' => 'required|string|max:255',
        ]);

        $masterTender = master_Tender::create($request->all());

        return redirect()->back()->with('success_tender', 'Data berhasil disimpan!');
    }

    public function show($id)
    {
        $masterTender = master_Tender::find($id);

        if (!$masterTender) {
            return response()->json([
                'status' => 0, 
                'msg' => 'Data not found'
            ], 404);
        }

        return response()->json([
            'status' => 1, 
            'data' => $masterTender
        ]);
    }

    public function updateDokumen(Request $request, $id)
    {
        $masterTender = master_Tender::findOrFail($id);

        $dokumenIds = $request->dokumen_ids ?? [];

        $masterTender->status_tender = "Menunggu Dokumen";
        $masterTender->save();

        return redirect()->route('masterTender.detail', $id)
            ->with('success', 'Syarat dokumen diperbarui dan status proyek berganti ke Menunggu Dokumen.');
        }
        
        public function syarat($id)
    {
        $masterTender = master_Tender::findOrFail($id);
        $masterDokumenTender = master_dokumenTender::all(); // daftar syarat dokumen

        return view('SyaratDokumen', compact('masterTender', 'masterDokumenTender'));
    }

    public function updateSyarat(Request $request, $id)
{
    $masterTender = master_Tender::findOrFail($id);

    // Ambil ID dokumen yang dicentang
    $dokumenIds = $request->dokumen_ids ?? [];

    // Simpan ke database (pastikan kolom untuk simpan array ada, misalnya JSON)
    $masterTender->dokumen_terpilih = $dokumenIds;
    $masterTender->total_syarat = count($dokumenIds);
    $masterTender->syarat_terpenuhi = 0; // default

    // Ubah status
    $masterTender->status_tender = "Menunggu Dokumen";
    $masterTender->save();

    return redirect()->route('masterTender.detail', $id)
        ->with('success', 'Syarat dokumen berhasil diperbarui. Status tender berubah ke Menunggu Dokumen.');
}


    public function destroy($id)
    {
        $masterTender = master_Tender::find($id);

        if (!$masterTender) {
            return response()->json([
                'status' => 0, 
                'msg' => 
                'Data not found'
            ], 404);
        }

        $masterTender->delete();

        return response()->json([
            'status' => 1,
            'msg' => 'Deleted successfully'
        ]);
    }
}

