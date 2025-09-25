<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\master_Tender;
use App\Models\SuratKeluar;

class BackupController extends Controller
{
    // Tampilkan daftar backup
    public function index()
    {
        $files = Storage::files('backups');
        $backups = [];

        foreach ($files as $file) {
            $backups[] = [
                'file' => basename($file),
                'date' => date('d-m-Y H:i', Storage::lastModified($file)),
                'size' => round(Storage::size($file) / 1024, 2) . ' KB',
            ];
        }

        return view('backup', compact('backups'));
    }

    // Buat backup manual
    public function create()
    {
        // Ambil data tender
        $tender = master_Tender::all();

        // Ambil data surat keluar yang sudah disetujui
        $surat = SuratKeluar::where('status', 'Disetujui')->get();

        // Gabungkan ke satu array
        $data = [
            'tender' => $tender,
            'surat_keluar' => $surat,
        ];

        // Konversi ke JSON (bisa gampang dibaca lagi)
        $filename = 'backup-' . date('Y-m-d_H-i-s') . '.json';
        Storage::put("backups/{$filename}", json_encode($data, JSON_PRETTY_PRINT));

        return redirect()->route('backup.index')->with('success', 'Backup berhasil dibuat.');
    }

    // Download file backup
    public function download($file)
    {
        $path = 'backups/' . $file;
        if (!Storage::exists($path)) {
            abort(404);
        }
        return Storage::download($path);
    }

    // Hapus backup
    public function delete($file)
    {
        $path = 'backups/' . $file;
        if (Storage::exists($path)) {
            Storage::delete($path);
            return redirect()->route('backup.index')->with('success', 'Backup berhasil dihapus.');
        }
        return redirect()->route('backup.index')->with('error', 'File tidak ditemukan.');
    }
}
