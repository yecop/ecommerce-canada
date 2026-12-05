<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Intercepta la petición para establecer el idioma global de Laravel.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Session::has('locale')) {
            // Si el usuario ya eligió un idioma, lo aplicamos
            App::setLocale(Session::get('locale'));
        } else {
            // De lo contrario, usamos el idioma por defecto configurado en config/app.php (en)
            App::setLocale(config('app.locale'));
        }

        return $next($request);
    }
}