<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // pastikan kamu pakai model User

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);
        $user = DB::table('user')
            ->where('username', $request->username)
            ->where('password', $request->password)
            ->first();

        if ($user) {
            $role = DB::table('RL_VU')
                ->where('NOMOR ROLE', $user->idrole)
                ->first();

            // simpan user dan role ke session
            $request->session()->put('user', $user);
            $request->session()->put('role', $role);

            // redirect sesuai role
            if ($role && $role->{'NAMA ROLE'} == 'Superadmin') {
                return redirect()->route('superadmin.dashboard');
            } elseif ($role && $role->{'NAMA ROLE'} == 'Admin') {
                return redirect()->route('adminn.dashboard');
            } else {
                $request->session()->forget(['user', 'role']);
                return redirect()->route('login')->withErrors([
                    'role' => 'Role tidak ditemukan.',
                ]);
            }
        }

        return back()->withErrors([
            'login' => 'Username atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        
        $request->session()->forget(['user', 'role']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
