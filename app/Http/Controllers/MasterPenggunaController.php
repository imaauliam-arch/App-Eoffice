<?php

namespace App\Http\Controllers;

use App\Models\MasterPengguna;
use Illuminate\Http\Request;

class MasterPenggunaController extends Controller
{
    public function index()
    {
        $MasterPengguna = MasterPengguna::latest()->paginate(10);
        return response()->json([
            'status' => 1,
            'data' => $MasterPengguna
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pengguna' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'departemen' => 'required|string|max:255',
            'hak_akses' => 'required|in:Admin,Pembuat,Pemeriksa,Penandatangan',
        ]);

        $pengguna = MasterPengguna::create($request->all());

        return redirect()->back()->with('success_pengguna', 'Data berhasil disimpan!');

    }

    public function show($id)
    {
        $pengguna = MasterPengguna::find($id);

        if (!$pengguna) {
            return response()->json([
                'status' => 0, 
                'msg' => 'Data not found'
            ], 404);
        }

        return response()->json([
            'status' => 1, 
            'data' => $pengguna
        ]);
    }

    public function update(Request $request, $id)
    {
        $pengguna = MasterPengguna::find($id);

        if (!$pengguna) {
            return response()->json([
                'status' => 0, 
                'msg' => 'Data not found'
            ], 404);
        }

        $pengguna->update($request->all());

        return response()->json([
            'status' => 1,
            'data' => $pengguna,
            'msg' => 'Updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $pengguna = MasterPengguna::find($id);

        if (!$pengguna) {
            return response()->json([
                'status' => 0, 
                'msg' => 
                'Data not found'
            ], 404);
        }

        $pengguna->delete();

        return response()->json([
            'status' => 1,
            'msg' => 'Deleted successfully'
        ]);
    }
}
