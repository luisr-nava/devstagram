<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    //
    public function index()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // validacion
        $request->request->add(['username' => Str::slug($request->username)]);

        $request->validate([
              'name' => 'required|max:30',
              'username' => 'required|unique:users|min:3|max:30',
              'email' => 'required|unique:users|email|max:60',
              'password' => 'required|min:6|max:255|confirmed'
          ]);
        // dd('Validación correcta');
        // $this->validate($request, [
        //     'name' => 'required|max:255',
        //     'username' => 'required|unique:users|min:3|max:255',
        //     'email' => 'required|unique:users|email|max:255',
        //     'password' => 'required|min:6|max:255'
        // ]);

        // Crear el usuario
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        // Autenticar usuario
        // auth()->attempt([
        //     'email' => $request->email,
        //     'password' => $request->password
        // ]);

        // Otra forma de autenticar
        // auth()->attempt($request->only('email', 'password'));

        Auth::attempt($request->only('email', 'password'));

        // Redireccionar
        return redirect()->route('posts.index');
    }
}
