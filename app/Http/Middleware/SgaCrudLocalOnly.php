<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class SgaCrudLocalOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        // No exponer el CRUD académico ni escribir en la base compartida
        // hasta que se integren los roles y permisos oficiales del SGA.
        abort_unless(app()->environment('local')
            && in_array($request->ip(), ['127.0.0.1', '::1'], true),
            403, 'El CRUD de demostración solo está disponible en el entorno local.');

        $local = realpath(database_path('sga_local.sqlite'));
        abort_unless($local !== false
            && DB::connection()->getDriverName() === 'sqlite'
            && realpath(DB::connection()->getDatabaseName()) === $local,
            503, 'Configure la base SQLite local sga_local.sqlite antes de usar el CRUD.');

        return $next($request);
    }
}
