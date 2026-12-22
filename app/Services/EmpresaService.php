<?php

namespace App\Services;

use App\Models\Empresa;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class EmpresaService
{
    /**
     * Números do banner do Portal da Empresa (partials/hero): vagas
     * publicadas, vagas ativas e candidaturas recebidas pela conta.
     */
    public function portalStats(User $user): array
    {
        $vagas = JobVacancy::where('user_id', $user->id);

        return [
            'vagas'        => (clone $vagas)->count(),
            'ativas'       => (clone $vagas)->where('status', 'active')->count(),
            'candidaturas' => JobApplication::whereHas('vacancy', fn ($q) => $q->where('user_id', $user->id))->count(),
        ];
    }

    /**
     * Atualiza os dados cadastrais da empresa. A razão social é o nome de
     * exibição da conta e o e-mail é o login, então os dois vivem em users e
     * precisam andar junto com a linha de empresas.
     */
    public function updateProfile(User $user, array $data): Empresa
    {
        return DB::transaction(function () use ($user, $data) {
            $user->update([
                'name'  => $data['razao_social'],
                'email' => $data['email'],
            ]);

            return Empresa::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'razao_social' => $data['razao_social'],
                    'telefone'     => $data['telefone'] ?? null,
                    'cidade'       => $data['cidade'] ?? null,
                    'descricao'    => $data['descricao'] ?? null,
                ]
            );
        });
    }
}
