<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ModelData;

class WelcomeController extends Controller
{
    public function index() {
        $user = Auth::user(); // user login

        // data sesuai role
        switch($user->role){
            case 'admin':
                $data = ModelData::all();
                break;
            case 'pembuat':
                $data = ModelData::where('created_by', $user->id)->get();
                break;
            case 'penandatangan':
                $data = ModelData::where('status', 'menunggu tanda tangan')->get();
                break;
            case 'pemeriksa':
                $data = ModelData::where('status', 'menunggu pemeriksaan')->get();
                break;
            default:
                $data = collect();
        }

        return view('welcome', compact('user','data'));
    }
}
