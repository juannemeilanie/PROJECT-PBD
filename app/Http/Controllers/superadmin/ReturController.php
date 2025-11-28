<?php

namespace App\Http\Controllers\superadmin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ReturController extends Controller
{
    public function index(){
        $retur = DB::select('SELECT * FROM returr');
        return view('superadmin.retur.retur', compact('retur'));
    }
}
