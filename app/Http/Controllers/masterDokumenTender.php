<?php

namespace App\Http\Controllers;

use App\Models\master_dokumenTender;
use Illuminate\Http\Request;

class masterDokumenTender extends Controller
{
    public function index()
    {
        $masterDokumenTender = master_dokumenTender::latest()->paginate(10);
        return response()->json([
            'status' => 1,
            'data' => $masterDokumenTender
        ]);
    }

        public function store(Request $request)
    {
        $request->validate([
            'jenis_dokumen' => 'required|string|max:255',
            'template_dokumen' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:2048', // file, bukan string
            'persyaratan_approval' => 'required|string|max:255',
        ]);

        // Simpan file di storage/app/public/templates
        if ($request->hasFile('template_dokumen')) {
            $path = $request->file('template_dokumen')->store('templates', 'public'); // simpan di storage/app/public/templates
        } else {
            $path = null;
        }

        // Simpan ke database
        $masterDokumenTender = master_dokumenTender::create([
            'jenis_dokumen' => $request->jenis_dokumen,
             'template_dokumen' => $path, // simpan path/file di db
            'persyaratan_approval' => $request->persyaratan_approval,
        ]);

        return redirect()->back()->with('success_dokumen', 'Data berhasil disimpan!');
    }


    public function show($id)
    {
        $masterDokumenTender = master_dokumenTender::find($id);

        if (!$masterDokumenTender) {
            return response()->json([
                'status' => 0, 
                'msg' => 'Data not found'
            ], 404);
        }

        return response()->json([
            'status' => 1, 
            'data' => $masterDokumenTender
        ]);
    }

    public function update(Request $request, $id)
    {
        $masterDokumenTender = master_dokumenTender::find($id);

        if (!$masterDokumenTender) {
            return response()->json([
                'status' => 0, 
                'msg' => 'Data not found'
            ], 404);
        }

        $masterDokumenTender->update($request->all());

        return response()->json([
            'status' => 1,
            'data' => $masterDokumenTender,
            'msg' => 'Updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $masterDokumenTender = master_dokumenTender::find($id);

        if (!$masterDokumenTender) {
            return response()->json([
                'status' => 0, 
                'msg' => 
                'Data not found'
            ], 404);
        }

        $masterDokumenTender->delete();

        return response()->json([
            'status' => 1,
            'msg' => 'Deleted successfully'
        ]);
    }
}

