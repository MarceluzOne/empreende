<?php

namespace App\Services;

use App\Models\JobSeeker;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Banco de talentos do Portal da Empresa: só currículos ativos cujo dono
 * consentiu em aparecer (JobSeeker::scopeVisibleToCompanies).
 */
class TalentPoolService
{
    /** Colunas do card da busca — o CPF nunca sai daqui. */
    private const CARD_COLUMNS = [
        'id', 'name', 'job_function', 'city', 'state', 'interest_area', 'experience', 'updated_at',
    ];

    public function search(?string $term, ?string $area, int $perPage = 12): LengthAwarePaginator
    {
        return JobSeeker::visibleToCompanies()
            ->when($term, function ($query, $term) {
                $like = '%' . addcslashes($term, '\%_') . '%';

                $query->where(function ($q) use ($like) {
                    $q->where('name', 'like', $like)
                      ->orWhere('job_function', 'like', $like)
                      ->orWhere('summary', 'like', $like);
                });
            })
            ->when($area, fn ($query, $area) => $query->where('interest_area', $area))
            ->select(self::CARD_COLUMNS)
            ->orderByDesc('updated_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Currículo completo para o modal. 404 se a pessoa desligou a visibilidade
     * ou o currículo foi inativado depois que a busca foi feita.
     */
    public function findVisible(string $id): JobSeeker
    {
        return JobSeeker::visibleToCompanies()->findOrFail($id);
    }
}
