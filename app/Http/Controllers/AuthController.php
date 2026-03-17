<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function registerForm(){
        return view('auth.register');
    }

    //metodo para guardar informacion en la base de datos
    public function register(Request $request){
        //recabar la informacion de ese formulario
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'is_admin' => $request->has('is_admin'),

            //uso de has para manejo de checkbox
            
        ]);

        //iniciar sesion de forma automatica
        Auth::login($user);

        return redirect()->route('libros.index');
    }

    //metodo para regresar vista de inicio de sesion
    public function loginForm(){
        return view('auth.login');
    }

    //metodo para iniciar sesion
    public function login(Request $request){
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        //realizar intento de inicio de sesion
        if(Auth::attempt($data)){
            //obtener informacion de la sesion y generar credenciales
            $request -> session()->regenerate();
            //redireccionar al usuario con su sesion iniciada
            return redirect()->route('libros.index');
        }

        //si los datos son incorrectos mandar un eror
        return back()->withErrors([
            'email' => 'Datos incorrectos',
        ]);
    }

    //metodo para cerrar sesion e invalidar las credenciales 
    public function logout(Request $request){
        //cerrar sesion
        Auth::logout();

        //invalidar credenciales en las sesiones, cierre
        $request -> session() -> invalidate();
        $request -> session() -> regenerateToken();

        return redirect('/acceso');
    }

    //Panel principal de admin
    public function adminDashboard(){
        return view('admin.dashboard');
    }

}
