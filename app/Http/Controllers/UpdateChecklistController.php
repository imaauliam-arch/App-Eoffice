<?php

namespace App\Http\Controllers;

use App\Models\UpdateChecklistDokumen;
use Illuminate\Http\Request;

class UpdateChecklistController extends Controller
{
     public function index()
    {
        $UpdateChecklist = UpdateChecklistDokumen::latest()->paginate(10);
        return response()->json([
            'status' => 1,
            'data' => $UpdateChecklist
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'Surat_permohonan' => 'required|string|max:255',
            'Proposal_teknis' => 'required|in:Upload_baru,Ambil_data_lama',
        ]);

        $UpdateChecklist = UpdateChecklistDokumen::create($request->all());

        return response()->json([
            'status' => 1,
            'data' => $UpdateChecklist
        ], 201);
    }

    public function show($id)
    {
        $UpdateChecklist = UpdateChecklistDokumen::find($id);

        if (!$UpdateChecklist) {
            return response()->json([
                'status' => 0, 
                'msg' => 'Data not found'
            ], 404);
        }

        return response()->json([
            'status' => 1, 
            'data' => $UpdateChecklist
        ]);
    }

    public function update(Request $request, $id)
    {
        $UpdateChecklist = UpdateChecklistDokumen::find($id);

        if (!$UpdateChecklist) {
            return response()->json([
                'status' => 0, 
                'msg' => 'Data not found'
            ], 404);
        }

        $UpdateChecklist->update($request->all());

        return response()->json([
            'status' => 1,
            'data' => $UpdateChecklist,
            'msg' => 'Updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $UpdateChecklist = UpdateChecklistDokumen::find($id);

        if (!$UpdateChecklist) {
            return response()->json([
                'status' => 0, 
                'msg' => 
                'Data not found'
            ], 404);
        }

        $UpdateChecklist->delete();

        return response()->json([
            'status' => 1,
            'msg' => 'Deleted successfully'
        ]);
    }
}
