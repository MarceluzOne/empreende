<?php

namespace App\Http\Controllers;

use App\Exceptions\DeployManifestException;
use App\Services\DeployVerificationService;

/**
 * Sistema → Versão: diz se o servidor está com os arquivos da versão do
 * último deploy. Só para os e-mails de SISTEMA_VERSAO_USUARIOS (middleware
 * system.access); para os demais a rota responde 404.
 */
class SystemController extends Controller
{
    public function __construct(private DeployVerificationService $deploy) {}

    public function version()
    {
        try {
            return view('system.version', ['report' => $this->deploy->verify(), 'warning' => null]);
        } catch (DeployManifestException $e) {
            return view('system.version', ['report' => null, 'warning' => $e->getMessage()]);
        }
    }

    public function clearCache()
    {
        $this->deploy->clearCaches();

        return back()->with('ok', 'Cache limpo: as telas serão recompiladas no próximo acesso.');
    }
}
