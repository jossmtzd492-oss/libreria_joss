<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
   //ruta para obtener los metodos del controlador libro
    Route::resource('libros', LibroController::class); 
});

//Ruta para obtener la informacion de un solo libro
Route::get('/libros/{id}/edit',[
    LibroController::class, 'edit'
])->name('libros.edit');

//ruta para actualizar el libro
Route::put('/libros/{id}', [
    LibroController::class, 'update'
])->name('libros.update');

//ruta para mostrar el formulario de registro
Route::get('/registro', [
    AuthController::class, 'registerForm'
])->name('registro');

//ruta para manejar registro del usuario
Route::post('/registro', [
    AuthController::class,'register'
])->name('registro.store');

//ruta para mostrar el formulario de inicio de sesion
Route::get('/acceso', [
    AuthController::class, 'loginForm'
])->name('acceso');

//ruta para verificar el inicio de sesion
Route::post('/acceso', [
    AuthController::class, 'login'
])->name('acceso.store');

//ruta para cerrar sesion
Route::post('/cerrar', [
    AuthController::class, 'logout'
])->name('cerrar');

Route::middleware(['auth', 'admin'])->group(function () {
    //ruta para admins
    Route::get('/admin-dashboard', [
        AuthController::class, 'adminDashboard'
    ])->name('admin-dashboard');

});
