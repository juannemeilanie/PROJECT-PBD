<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AreturController extends Controller
{
    public function index(){
        $retur = DB::select('SELECT * FROM returr');
        return view('adminn.retur.retur', compact('retur'));
    }
}
