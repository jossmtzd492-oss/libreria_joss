<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //verificar sesion activa
        if(!Auth::check()){

            return redirect()->route('registro')
            ->with('error', 'Se debe registrar e iniciar sesion');
        }

        //verificar que la sesion sea de un administrador 
        if(!Auth::user()->is_admin){
            return redirect()->route('libros.index')
            ->with('error', 'No cuentas con permisos de admin');
        }

        return $next($request);
    }
}
