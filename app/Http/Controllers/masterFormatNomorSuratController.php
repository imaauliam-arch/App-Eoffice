<?php

namespace App\Http\Controllers;

use App\Models\master_formatNomorSurat;
use Illuminate\Http\Request;

class masterFormatNomorSuratController extends Controller
{
    public function index()
    {
        $masterFormatNomorSurat = master_formatNomorSurat::latest()->paginate(10);
        return response()->json([
            'status' => 1,
            'data' => $masterFormatNomorSurat
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'format_penomoran'  => 'required|string|max:255',
        ]);

        $masterFormatNomorSurat = master_formatNomorSurat::create($request->all());

        return redirect()->back()->with('success_nomor', 'Data berhasil disimpan!');
    }

    public function show($id)
    {
        $masterFormatNomorSurat = master_formatNomorSurat::find($id);

        if (!$masterFormatNomorSurat) {
            return response()->json([
                'status' => 0, 
                'msg' => 'Data not found'
            ], 404);
        }

        return response()->json([
            'status' => 1, 
            'data' => $masterFormatNomorSurat
        ]);
    }

    public function update(Request $request, $id)
    {
        $masterFormatNomorSurat = master_formatNomorSurat::find($id);

        if (!$masterFormatNomorSurat) {
            return response()->json([
                'status' => 0, 
                'msg' => 'Data not found'
            ], 404);
        }

        $masterFormatNomorSurat->update($request->all());

        return response()->json([
            'status' => 1,
            'data' => $masterFormatNomorSurat,
            'msg' => 'Updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $masterFormatNomorSurat = master_formatNomorSurat::find($id);

        if (!$masterFormatNomorSurat) {
            return response()->json([
                'status' => 0, 
                'msg' => 
                'Data not found'
            ], 404);
        }

        $masterFormatNomorSurat->delete();
        return response()->json([
            'status' => 1,
            'msg' => 'Deleted successfully'
        ]);
    }
}
