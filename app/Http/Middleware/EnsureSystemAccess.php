<?php

namespace App\Http\Middleware;

use App\Support\SystemAccess;
use Closure;
use Illuminate\Http\Request;

/**
 * Ferramentas de sistema: quem não está em SISTEMA_VERSAO_USUARIOS recebe 404,
 * e não 403, para a tela nem parecer existir.
 */
class EnsureSystemAccess
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless(SystemAccess::allows($request->user()), 404);

        return $next($request);
    }
}
