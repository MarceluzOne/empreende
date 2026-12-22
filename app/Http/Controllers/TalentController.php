<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchTalentsRequest;
use App\Services\EmpresaService;
use App\Services\TalentPoolService;

/**
 * Banco de talentos do Portal da Empresa: busca de currículos que os
 * candidatos deixaram visíveis.
 */
class TalentController extends Controller
{
    public function __construct(private TalentPoolService $talents) {}

    public function index(SearchTalentsRequest $request, EmpresaService $empresas)
    {
        return view('portal.empresa.talentos', [
            'talentos'      => $this->talents->search($request->term(), $request->area()),
            'interestAreas' => config('sites.empreendevitoria.interest_areas', []),
            'stats'         => $empresas->portalStats($request->user()),
        ]);
    }

    /**
     * Fragmento HTML do currículo, carregado dentro do modal da busca.
     */
    public function show(string $id)
    {
        return view('portal.empresa.talentos.show', ['jobSeeker' => $this->talents->findVisible($id)]);
    }
}
