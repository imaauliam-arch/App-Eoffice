<?php

namespace App\Http\Controllers;

use App\Models\master_jenisSurat;
use Illuminate\Http\Request;

class masterJenisSuratController extends Controller
{
     public function index()
    {
        $jenisSurat = master_jenisSurat::latest()->paginate(10);
        return view('suratKeluar', compact('jenisSurat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Nama_jenisSurat'  => 'required|string|max:255',
        ]);

        $masterJenisSurat = master_jenisSurat::create($request->all());

         return redirect()->back()->with('success_jenis', 'Data berhasil disimpan!');

    }

    public function show($id)
    {
        $masterJenisSurat = master_jenisSurat::find($id);

        if (!$masterJenisSurat) {
            return response()->json([
                'status' => 0, 
                'msg' => 'Data not found'
            ], 404);
        }

        return response()->json([
            'status' => 1, 
            'data' => $masterJenisSurat
        ]);
    }

    public function update(Request $request, $id)
    {
        $masterJenisSurat = master_jenisSurat::find($id);

        if (!$masterJenisSurat) {
            return response()->json([
                'status' => 0, 
                'msg' => 'Data not found'
            ], 404);
        }

        $masterJenisSurat->update($request->all());

        return response()->json([
            'status' => 1,
            'data' => $masterJenisSurat,
            'msg' => 'Updated successfully'
        ]);
    }

     public function destroy($id)
    {
        $masterJenisSurat = master_jenisSurat::find($id);

        if (!$masterJenisSurat) {
            return response()->json([
                'status' => 0,
                'msg' => 'Data not found'
            ], 404);
        }

        $masterJenisSurat->delete();

        return response()->json([
            'status' => 1,
            'msg' => 'Deleted successfully'
        ]);
    }
}
