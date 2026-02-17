<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view ('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            session::put('admin', [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email,
            ]);
            return redirect('/')->with('success','Login berhasil!');
        }
        return back()->with('error','Email atau password salah!');
    }

    public function logout()
    {
        Session::forget('admin');
        return redirect('/login')->with('success','Logout berhasil!');
    }
}
