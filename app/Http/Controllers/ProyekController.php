<?php

namespace App\Http\Controllers;

use App\Models\proyek;
use Illuminate\Http\Request;

class ProyekController extends Controller
{
    public function index()
    {
        $ProyekController = proyek::latest()->paginate(10);
        return response()->json([
            'status' => 1,
            'data' => $ProyekController
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_proyek'  => 'required|string|max:255',
            'status_proyek'  => 'required|string|max:255',
        ]);

        $ProyekController = proyek::create($request->all());

        return redirect()->back()->with('success_proyek', 'Data berhasil disimpan!');
    }

    public function show($id)
    {
        $ProyekController = proyek::find($id);

        if (!$ProyekController) {
            return response()->json([
                'status' => 0, 
                'msg' => 'Data not found'
            ], 404);
        }

        return response()->json([
            'status' => 1, 
            'data' => $ProyekController
        ]);
    }

    public function create()
    {
        $jenisProyek = proyek::select('jenis_tender')->distinct()->pluck('jenis_tender');
        $statusProyek = proyek::select('status_tender')->distinct()->pluck('status_tender');

        return view('master-tender.create', compact('jenisProyek', 'statusProyek'));
    }


    public function update(Request $request, $id)
    {
        $ProyekController = proyek::find($id);

        if (!$ProyekController) {
            return response()->json([
                'status' => 0, 
                'msg' => 'Data not found'
            ], 404);
        }

        $ProyekController->update($request->all());

        return response()->json([
            'status' => 1,
            'data' => $ProyekController,
            'msg' => 'Updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $ProyekController = proyek::find($id);

        if (!$ProyekController) {
            return response()->json([
                'status' => 0, 
                'msg' => 
                'Data not found'
            ], 404);
        }

        $ProyekController->delete();

        return response()->json([
            'status' => 1,
            'msg' => 'Deleted successfully'
        ]);
    }
}
