<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Str;

/**
 * Quem pode abrir as ferramentas de sistema (Sistema → Versão).
 *
 * Não é papel nem permissão: a lista vem de SISTEMA_VERSAO_USUARIOS no .env
 * (config/deploy.php). Não passa pelo Gate de propósito — o Gate::before do
 * AppServiceProvider libera tudo para o SUPER_ADMIN_EMAIL, e aqui a regra é
 * só a lista.
 */
final class SystemAccess
{
    public static function allows(?User $user): bool
    {
        if ($user === null || ! $user->isFuncionario()) {
            return false;
        }

        return in_array(Str::lower($user->email), config('deploy.allowed_emails', []), true);
    }
}
