<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PalabraCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Si NO se escribe 'artur' en el parámetro 'secreto' de la URL, le mostramos codigo incorrecto
        if ($request->query('palabra') !== 'artur') {
            return response('¡Código incorrecto!', 403);
        }

        // Si la palabra es correcta, permitimos que la peticion continue
        return $next($request);
    }
}