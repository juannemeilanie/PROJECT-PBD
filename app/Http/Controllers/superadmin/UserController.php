<?php

namespace App\Http\Controllers\superadmin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function index(){
        $users = DB::select('SELECT * FROM US_VU');
        return view('superadmin.user.datauser', compact('users'));
    }

    public function create(){
        $roles = DB::select('SELECT * FROM RL_VU');

        return view('superadmin.user.tambahuser', compact('roles'));
    }

    public function store(Request $request){
        $request->validate([
            'nama' => 'required',
            'username' => 'required',
            'password' => 'required',
            'idrole' => 'required',
        ]);
        DB::table('user')->insert([
            'username' => $request->username,
            'password' => $request->password,
            'nama' => $request->nama,
            'idrole' => $request->idrole,
        ]);
        return redirect()->route('superadmin.user.index')->with('success', 'User berhasil ditambahkan');
    }
}
