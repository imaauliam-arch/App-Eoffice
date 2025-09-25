<?php

namespace App\Http\Controllers;

use App\Models\master_Tender;
use Illuminate\Http\Request;

class LaporanTenderController extends Controller
{
    public function index(Request $request)
    {
        // ambil tender yang sudah disetujui
        $query = master_Tender::where('status_tender', 'Disetujui');

        // fitur pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_tender', 'like', "%{$search}%")
                  ->orWhere('klien', 'like', "%{$search}%")
                  ->orWhere('status_tender', 'like', "%{$search}%");
            });
        }

        // ambil tender + dokumen yang diupload user
        $laporan = $query->with(['dokumenUser'])->get();

        return view('laporan', compact('laporan'));
    }
}
