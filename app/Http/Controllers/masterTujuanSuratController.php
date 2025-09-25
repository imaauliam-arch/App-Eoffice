<?php

namespace App\Http\Controllers;

use App\Models\master_tujuanSurat;
use Illuminate\Http\Request;

class masterTujuanSuratController extends Controller
{
    public function index()
    {
        $masterTujuanSurat = master_tujuanSurat::latest()->paginate(10);
        return response()->json([
            'status' => 1,
            'data' => $masterTujuanSurat
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_penerima'  => 'required|string|max:255',
            'perusahaan' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'kontak' => 'required|string|max:50',
        ]);

        $masterTujuanSurat = master_tujuanSurat::create($request->all());

         return redirect()->back()->with('success_tujuan', 'Data berhasil disimpan!');
    }

    public function show($id)
    {
        $masterTujuanSurat = master_tujuanSurat::find($id);

        if (!$masterTujuanSurat) {
            return response()->json([
                'status' => 0, 
                'msg' => 'Data not found'
            ], 404);
        }

        return response()->json([
            'status' => 1, 
            'data' => $masterTujuanSurat
        ]);
    }

    public function update(Request $request, $id)
    {
        $masterTujuanSurat = master_tujuanSurat::find($id);

        if (!$masterTujuanSurat) {
            return response()->json([
                'status' => 0, 
                'msg' => 'Data not found'
            ], 404);
        }

        $masterTujuanSurat->update($request->all());

        return response()->json([
            'status' => 1,
            'data' => $masterTujuanSurat,
            'msg' => 'Updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $masterTujuanSurat = master_tujuanSurat::find($id);

        if (!$masterTujuanSurat) {
            return response()->json([
                'status' => 0, 
                'msg' => 
                'Data not found'
            ], 404);
        }

        $masterTujuanSurat->delete();
        return response()->json([
            'status' => 1,
            'msg' => 'Deleted successfully'
        ]);
    }
}
