<?php

namespace App\Http\Controllers;

use  App\Models\SuratKeluar;
use  App\Models\master_jenisSurat;
use  App\Models\master_tujuanSurat;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SuratKeluarController extends Controller
{
    public function index()
{
    $jenisSurat = master_jenisSurat::all();
    $SuratKeluar = SuratKeluar::with('jenisSurat')
                    ->orderBy('id', 'asc')
                    ->paginate(10);

    return view('DftrSuratKeluar', compact('SuratKeluar', 'jenisSurat'));
}

public function create()
{
    $jenisSurat = master_jenisSurat::all();
    $tujuanSurat = master_tujuanSurat::all();

    return view('suratKeluar', compact('jenisSurat', 'tujuanSurat'));
}

    public function store(Request $request)
    {
        $data = $request->all();

        if ($request->hasFile('lampiran')) {
            $data['lampiran'] = $request->file('lampiran')->store('lampiran_surat', 'public');
        }

        SuratKeluar::create($data);

        // redirect ke index supaya view selalu terisi variabel
        return redirect()->route('surat-keluar.index')->with('success', 'Surat berhasil disimpan!');
    
        if($request->hasFile('file_surat')){
            $filename = time().'_'.$request->file('file_surat')->getClientOriginalName();
            $request->file('file_surat')->storeAs('public/surat_keluar', $filename);
            $surat->file_surat = $filename;
            $surat->save();
        }
    }

    public function show($id)
{
    $surat = SuratKeluar::with('jenisSurat')->findOrFail($id);
    return response()->json([
        'status' => 1,
        'data' => [
            'id' => $surat->id,
            'nomor' => $surat->nomor_surat,
            'tanggal_surat' => $surat->tanggal_surat,
            'jenis_surat' => $surat->jenisSurat->nama_jenisSurat ?? '-',
            'perihal' => $surat->perihal,
            'tujuan_surat' => $surat->tujuan_surat,
            'status' => $surat->status ?? 'Draft',
            'file_path' => $surat->file_lampiran ?? null,
        ]
    ]);
}

public function download($id)
{
    $surat = SuratKeluar::with('jenisSurat')->findOrFail($id);

    $pdf = Pdf::loadView('template', compact('surat')); 

    // **Ganti nama file supaya aman**
    $nomorSafe = str_replace(['/', '\\'], '-', $surat->nomor_surat);

    return $pdf->download("surat-{$nomorSafe}.pdf");
} 


public function edit($id)
{
    $surat = SuratKeluar::findOrFail($id);
    $jenisSurat = master_jenisSurat::all();
    return view('suratKeluarEdit', compact('surat', 'jenisSurat'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'jenis_surat'   => 'required|string',
        'tanggal_surat' => 'required|date',
        'perihal'       => 'required|string|max:255',
        'tujuan_surat'  => 'required|string',
        'isi_surat'     => 'nullable|string',
        'lampiran'      => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
    ]);

    $surat = SuratKeluar::findOrFail($id);

    $data = $request->only([
        'jenis_surat',
        'tanggal_surat',
        'perihal',
        'tujuan_surat',
        'isi_surat'
    ]);

    if ($request->hasFile('lampiran')) {
        $file = $request->file('lampiran');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('lampiran'), $filename);
        $data['lampiran'] = $filename;
    }

    $surat->update($data);

    return redirect()->route('surat-keluar.index')->with('success', 'Surat berhasil diperbarui.');
}

    public function destroy($id)
    {
        $SuratKeluar = SuratKeluar::find($id);

        if (!$SuratKeluar) {
            return response()->json([
                'status' => 0, 
                'msg' => 
                'Data not found'
            ], 404);
        }

        $SuratKeluar->delete();

        return response()->json([
            'status' => 1,
            'msg' => 'Deleted successfully'
        ]);
    }

    // Kirim ke penandatangan (hanya admin)
public function kirimPersetujuan($id)
{
    $surat = SuratKeluar::findOrFail($id);
    $surat->status = 'Menunggu Persetujuan';
    $surat->save();

    return redirect()->route('surat-keluar.index')->with('success', 'Surat berhasil dikirim ke penandatangan.');
}
public function suratSiap()
{
    // Ambil hanya surat yang sudah dikirim admin ke penandatangan
    $suratSiap = SuratKeluar::with('jenisSurat')
                  ->where('status', 'Menunggu Persetujuan')
                  ->orderBy('tanggal_surat', 'desc')
                  ->get();

    return view('suratsiap', compact('suratSiap'));
}

// SuratKeluarController.php
public function arsip()
{
    // ambil hanya surat yang sudah disetujui
    $arsip = SuratKeluar::where('status', 'Disetujui')
                ->orderBy('updated_at', 'desc')
                ->get();

    return view('Arsip', compact('arsip'));
}

// Generate nomor surat (setelah disetujui)
public function generateNomor($id)
{
    $surat = SuratKeluar::findOrFail($id);

    if ($surat->status !== 'Disetujui') {
        return redirect()->back()->with('error', 'Surat belum disetujui.');
    }

    // Contoh format: 001/HRD/IX/2025
    $nomor = str_pad($surat->id, 3, '0', STR_PAD_LEFT) . '/HRD/' . date('m') . '/' . date('Y');
    $surat->nomor_surat = $nomor;
    $surat->save();

    return redirect()->route('surat-keluar.index')->with('success', 'Nomor surat berhasil dibuat.');
}

public function kirim($id)
{
    $surat = SuratKeluar::findOrFail($id);
    $surat->status = 'Menunggu Persetujuan';
    $surat->save();

    return redirect()->back()->with('success', 'Surat berhasil dikirim ke penandatangan.');
}

public function setujui($id)
{
    $surat = SuratKeluar::findOrFail($id);
    $surat->status = 'Disetujui';

    // generate nomor surat otomatis
    $lastNumber = SuratKeluar::whereYear('tanggal_surat', now()->year)->count() + 1;
    $formatNomor = str_pad($lastNumber, 3, '0', STR_PAD_LEFT).'/SK/'.now()->format('m/Y');

    $surat->nomor_surat = $formatNomor;
    $surat->save();

    // setelah disetujui → pindah ke arsip
    return redirect()->route('arsip.index')->with('success', 'Surat berhasil disetujui & masuk arsip.');
}


public function tolak($id)
{
    $surat = SuratKeluar::findOrFail($id);
    $surat->status = 'Ditolak';
    $surat->save();

    return redirect()->back()->with('success', 'Surat ditolak.');
}

}
