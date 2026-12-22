<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * O manifesto do deploy não está no servidor ou não dá para ler. Não é erro de
 * sistema: a tela Sistema → Versão mostra a mensagem e diz o que fazer.
 */
class DeployManifestException extends RuntimeException
{
    public static function missing(): self
    {
        return new self(
            'O arquivo deploy-manifest.json não está na pasta do Laravel. Ele é gerado pelo deploy/build.ps1 '
            .'junto com a pasta de deploy: suba-o para /laravel/ e recarregue esta página.'
        );
    }

    public static function invalid(): self
    {
        return new self(
            'O deploy-manifest.json do servidor está corrompido ou incompleto. Suba de novo o que foi gerado '
            .'pelo deploy/build.ps1, sem editar.'
        );
    }
}
