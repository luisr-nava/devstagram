<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    //
    public function index()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {

        // $start = microtime(true);

        // dd('Autenticando...');
        $request->validate([
              'email' => 'required|email',
             'password' => 'required'
         ]);

        // dump('validación', microtime(true) - $start);

        if (!Auth::attempt($request->only('email', 'password'), $request->remember)) {
            // dump('auth', microtime(true) - $start);
            return back()->with('mensaje', 'Credenciales Incorrectas');
        }
        return redirect()->route('posts.index', Auth::user()->username);


    }
}
