<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarEdad
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //Bloquear acceso a usuarios menores de edad
        if($request->input('edad') < 18) {
            return redirect('/acceso-denegado');
        }
        //Si cumple la condición, la petición continúa su curso normal
        return $next($request);
    }
}
