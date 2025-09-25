<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class MaintenanceController extends Controller
{
    public function index()
    {
        // cek status maintenance
        $isDown = file_exists(storage_path('framework/down'));
        $message = null;

        if ($isDown) {
            $json = json_decode(file_get_contents(storage_path('framework/down')), true);
            $message = $json['message'] ?? null;
        }

        return view('maintenance', [
            'isDown' => $isDown,
            'message' => $message,
        ]);
    }

    public function toggle(Request $request)
    {
        if ($request->has('status') && $request->status == 'on') {
            Artisan::call('down', [
                '--message' => $request->pesan ?? 'Sistem sedang dalam perawatan.',
            ]);
        } else {
            Artisan::call('up');
        }

        return redirect()->route('maintenance.index')->with('success', 'Pengaturan maintenance berhasil disimpan.');
    }
}
