<?php

namespace App\Services;

use App\Exceptions\DeployManifestException;
use Illuminate\Support\Facades\Artisan;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Confere se os arquivos do servidor são os da versão do deploy-manifest.json.
 *
 * O manifesto (gerado pelo deploy/build.ps1) traz o commit e, para cada
 * arquivo que o site usa, o SHA-1 do conteúdo com CRLF trocado por LF — o
 * FTP pode mexer no fim de linha, e isso não é diferença de verdade. A conta
 * aqui é a mesma do script, senão nada bateria.
 */
class DeployVerificationService
{
    /**
     * @return array{version: array, release: array, total: int, different: string[], missing: string[], extra: string[]}
     */
    public function verify(): array
    {
        $manifest = $this->readManifest();
        $files    = $manifest['files'];

        [$different, $missing] = $this->compare($files);

        return [
            'version'   => [
                'commit'       => $manifest['commit'],
                'commit_short' => substr($manifest['commit'], 0, 7),
                'subject'      => $manifest['subject'] ?? '',
                'committed_at' => $manifest['committed_at'] ?? null,
                'generated_at' => $manifest['generated_at'] ?? null,
            ],
            'release'   => $this->release($manifest),
            'total'     => count($files),
            'different' => $different,
            'missing'   => $missing,
            'extra'     => $this->extraFiles($files),
        ];
    }

    /**
     * O que entrou na versão e o que foi enviado no deploy, como o
     * build.ps1 gravou. Manifestos antigos não têm esses campos: vêm vazios.
     */
    private function release(array $manifest): array
    {
        $deploy = $manifest['deploy'] ?? [];

        return [
            'from_short' => isset($deploy['from']) ? substr($deploy['from'], 0, 7) : null,
            'from_ref'   => $deploy['from_ref'] ?? null,
            'uploaded'   => $deploy['uploaded'] ?? [],
            'deleted'    => $deploy['deleted'] ?? [],
            'sql'        => $deploy['sql'] ?? [],
            'changes'    => $manifest['changes'] ?? [],
            'history'    => $manifest['history'] ?? [],
        ];
    }

    /**
     * Apaga as views compiladas e os caches de config e rotas. O FTP pode
     * manter a data antiga do .blade.php, e aí o Blade não recompila sozinho.
     * Não usa cache:clear: ele zeraria também os contadores de tentativas.
     */
    public function clearCaches(): void
    {
        foreach (['view:clear', 'config:clear', 'route:clear'] as $command) {
            Artisan::call($command);
        }
    }

    private function readManifest(): array
    {
        $path = config('deploy.manifest_path');

        if (! is_file($path)) {
            throw DeployManifestException::missing();
        }

        $manifest = json_decode((string) file_get_contents($path), true);

        if (! is_array($manifest) || empty($manifest['commit']) || ! is_array($manifest['files'] ?? null)) {
            throw DeployManifestException::invalid();
        }

        return $manifest;
    }

    /**
     * @param array<string, string> $files caminho relativo => hash esperado
     * @return array{0: string[], 1: string[]} [diferentes, faltando]
     */
    private function compare(array $files): array
    {
        $different = [];
        $missing   = [];

        foreach ($files as $path => $expected) {
            $full = base_path($path);

            if (! is_file($full)) {
                $missing[] = $path;
            } elseif (self::hash($full) !== $expected) {
                $different[] = $path;
            }
        }

        return [$different, $missing];
    }

    /**
     * Arquivos no servidor que a versão não tem: apagados no git, mas que o
     * FTP nunca remove sozinho — uma rota ou controller removido continuaria ativo.
     *
     * @param array<string, string> $files
     * @return string[]
     */
    private function extraFiles(array $files): array
    {
        $extra = [];

        foreach (config('deploy.scanned_dirs', []) as $dir) {
            foreach ($this->listFiles(base_path($dir)) as $path) {
                if (! isset($files[$path])) {
                    $extra[] = $path;
                }
            }
        }

        sort($extra);

        return $extra;
    }

    /**
     * @return string[] caminhos relativos à raiz do Laravel, com "/"
     */
    private function listFiles(string $dir): array
    {
        if (! is_dir($dir)) {
            return [];
        }

        $paths = [];
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS));

        foreach ($iterator as $file) {
            $relative = substr($file->getPathname(), strlen(base_path()) + 1);
            $paths[]  = str_replace('\\', '/', $relative);
        }

        return $paths;
    }

    /**
     * Mesma conta do deploy/build.ps1: SHA-1 do conteúdo com CRLF → LF.
     */
    public static function hash(string $fullPath): string
    {
        return sha1(str_replace("\r\n", "\n", (string) file_get_contents($fullPath)));
    }
}
