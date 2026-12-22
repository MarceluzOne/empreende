<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\JobApplication;
use App\Models\JobSeeker;
use App\Models\JobVacancy;
use App\Models\ServiceProvider;
use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateResumeVisibilityRequest;
use App\Http\Requests\UpdateServiceProviderRequest;
use App\Services\EventService;
use App\Services\JobSeekerService;
use App\Services\JobVacancyService;
use App\Services\ServiceProviderService;
use App\Services\UserService;
use App\Support\Document;
use Illuminate\Http\Request;

class PortalUsuarioController extends Controller
{
    private array $interestAreas = [
        'Administração', 'Tecnologia da Informação', 'Saúde', 'Educação',
        'Construção Civil', 'Comércio e Vendas', 'Indústria', 'Logística',
        'Gastronomia', 'Serviços Gerais', 'Jurídico', 'Contabilidade / Finanças', 'Outros',
    ];

    private array $experienceLevels = [
        'Sem experiência', 'Até 6 meses', '6 meses a 1 ano',
        '1 ano a 2 anos', '2 anos a 3 anos', '3 anos a 5 anos', 'Mais de 5 anos',
    ];

    public function __construct(
        private JobSeekerService $service,
        private ServiceProviderService $services
    ) {}

    public function index(Request $request)
    {
        $user = auth()->user();

        $perfil = $this->service->forUser($user);

        $cpf = $this->profileCpf($perfil);

        // Casa participações por e-mail OU CPF, para reconhecer a mesma pessoa
        // mesmo que ela tenha se inscrito no evento usando outro e-mail.
        $meusEventos = EventParticipant::where(fn($q) => $this->matchUser($q, $user, $cpf))
            ->with(['event.speaker', 'attendances'])
            ->latest()
            ->get();

        $eventosDisponiveis = app(EventService::class)->availableForPortal($meusEventos->pluck('event_id'));

        $minhasCandidaturas = $perfil
            ? JobApplication::where('job_seeker_id', $perfil->id)
                ->with('vacancy')
                ->latest()
                ->get()
            : collect();

        $vagasCandidadasIds = $minhasCandidaturas->pluck('job_vacancy_id');

        // Filtro por área de interesse: só vale se for uma das áreas
        // conhecidas, para não abrir a query a qualquer texto vindo da URL.
        $areaFiltro = in_array($request->query('area'), $this->interestAreas, true)
            ? $request->query('area')
            : null;

        $vagas = JobVacancy::where('status', 'active')
            ->whereNotIn('id', $vagasCandidadasIds)
            ->when($areaFiltro, fn($q) => $q->where('interest_area', $areaFiltro))
            ->latest()
            ->get();

        // Contato da empresa pelo CNPJ da vaga, não por quem a cadastrou.
        $contatosEmpresa = app(JobVacancyService::class)
            ->companyContacts($vagas->concat($minhasCandidaturas->pluck('vacancy')));

        // Cadastros feitos na página pública de Serviços, reconhecidos pelo
        // CPF informado lá ou pelo e-mail da conta.
        $meusServicos = $this->services->forCandidate($user->email, $cpf);

        return view('portal.usuario.index', [
            'meusEventos'        => $meusEventos,
            'eventosDisponiveis' => $eventosDisponiveis,
            'vagas'              => $vagas,
            'contatosEmpresa'    => $contatosEmpresa,
            'perfil'             => $perfil,
            'minhasCandidaturas' => $minhasCandidaturas,
            'vagasCandidadasIds' => $vagasCandidadasIds,
            'meusServicos'       => $meusServicos,
            'interestAreas'      => $this->interestAreas,
            'areaFiltro'         => $areaFiltro,
        ]);
    }

    // ── Currículo ──────────────────────────────────────────────

    public function createCurriculo()
    {
        if ($this->service->forUser(auth()->user())) {
            return redirect()->route('portal.usuario')->with('info', 'Você já possui um currículo. Use a opção Editar.');
        }

        return view('portal.usuario.curriculo.create', [
            'interestAreas' => $this->interestAreas,
            'experienceLevels' => $this->experienceLevels,
        ]);
    }

    public function storeCurriculo(Request $request)
    {
        $request->validate([
            'name'                         => 'required|string|max:255',
            'cpf'                          => 'nullable|string|max:14',
            'job_function'                 => 'required|string|max:255',
            'interest_area'                => 'required|string|max:100',
            'city'                         => 'nullable|string|max:100',
            'state'                        => 'nullable|string|max:2',
            'phone'                        => 'nullable|string|max:20',
            'email'                        => 'nullable|email|max:255',
            'linkedin_url'                 => 'nullable|url|max:255',
            'github_url'                   => 'nullable|url|max:255',
            'summary'                      => 'nullable|string|max:2000',
            'skills'                       => 'nullable|string|max:1000',
            'experience'                   => 'nullable|string|max:50',
            'experiences'                  => 'nullable|array',
            'experiences.*.company'        => 'nullable|string|max:255',
            'experiences.*.role'           => 'nullable|string|max:255',
            'experiences.*.start'          => 'nullable|string|max:20',
            'experiences.*.end'            => 'nullable|string|max:20',
            'experiences.*.activities'     => 'nullable|string|max:2000',
            'education'                    => 'nullable|array',
            'education.*.course'           => 'nullable|string|max:255',
            'education.*.institution'      => 'nullable|string|max:255',
            'education.*.year'             => 'nullable|string|max:50',
            'languages'                    => 'nullable|array',
            'languages.*.language'         => 'nullable|string|max:100',
            'languages.*.level'            => 'nullable|string|max:50',
            'certifications'               => 'nullable|array',
            'certifications.*'             => 'nullable|string|max:255',
        ], [
            'name.required'          => 'O nome é obrigatório.',
            'job_function.required'  => 'Informe a função desejada.',
            'interest_area.required' => 'Selecione uma área de interesse.',
        ]);

        $this->service->store($request->all());

        return redirect()->route('portal.usuario')->with('success', 'Currículo criado com sucesso!');
    }

    public function editCurriculo()
    {
        $perfil = $this->currentProfile();

        return view('portal.usuario.curriculo.edit', [
            'perfil'          => $perfil,
            'interestAreas'   => $this->interestAreas,
            'experienceLevels'=> $this->experienceLevels,
        ]);
    }

    public function updateCurriculo(Request $request)
    {
        $perfil = $this->currentProfile();

        $request->validate([
            'name'                         => 'required|string|max:255',
            'cpf'                          => 'nullable|string|max:14',
            'job_function'                 => 'required|string|max:255',
            'interest_area'                => 'required|string|max:100',
            'city'                         => 'nullable|string|max:100',
            'state'                        => 'nullable|string|max:2',
            'phone'                        => 'nullable|string|max:20',
            'email'                        => 'nullable|email|max:255',
            'linkedin_url'                 => 'nullable|url|max:255',
            'github_url'                   => 'nullable|url|max:255',
            'summary'                      => 'nullable|string|max:2000',
            'skills'                       => 'nullable|string|max:1000',
            'experience'                   => 'nullable|string|max:50',
            'experiences'                  => 'nullable|array',
            'experiences.*.company'        => 'nullable|string|max:255',
            'experiences.*.role'           => 'nullable|string|max:255',
            'experiences.*.start'          => 'nullable|string|max:20',
            'experiences.*.end'            => 'nullable|string|max:20',
            'experiences.*.activities'     => 'nullable|string|max:2000',
            'education'                    => 'nullable|array',
            'education.*.course'           => 'nullable|string|max:255',
            'education.*.institution'      => 'nullable|string|max:255',
            'education.*.year'             => 'nullable|string|max:50',
            'languages'                    => 'nullable|array',
            'languages.*.language'         => 'nullable|string|max:100',
            'languages.*.level'            => 'nullable|string|max:50',
            'certifications'               => 'nullable|array',
            'certifications.*'             => 'nullable|string|max:255',
        ], [
            'name.required'          => 'O nome é obrigatório.',
            'job_function.required'  => 'Informe a função desejada.',
            'interest_area.required' => 'Selecione uma área de interesse.',
        ]);

        $this->service->update($perfil, $request->all());

        return redirect()->route('portal.usuario')->with('success', 'Currículo atualizado com sucesso!');
    }

    /**
     * Liga ou desliga o currículo no banco de talentos do Portal da Empresa.
     */
    public function updateVisibilidade(UpdateResumeVisibilityRequest $request)
    {
        $visible = $request->boolean('visible');

        $this->service->setVisibility($this->currentProfile(), $visible);

        return back()->with('success', $visible
            ? 'Seu currículo agora aparece na busca das empresas.'
            : 'Seu currículo não aparece mais na busca das empresas.');
    }

    public function destroyCurriculo()
    {
        $perfil = $this->currentProfile();

        $this->service->destroy($perfil);

        return redirect()->route('portal.usuario')->with('success', 'Currículo excluído com sucesso.');
    }

    // ── Prestador de serviço ───────────────────────────────────

    /**
     * Edição do cadastro público de /servicos pelo próprio dono. Volta para
     * análise da equipe a cada alteração.
     */
    public function updateServico(UpdateServiceProviderRequest $request, ServiceProvider $service)
    {
        abort_unless($this->ownsService($service), 403, 'Este cadastro não pertence à sua conta.');

        $this->services->updateFromPortal(
            $service,
            $request->safe()->except('business_image'),
            $request->input('business_image')
        );

        return back()->with('success', 'Serviço atualizado! O cadastro voltou para análise da equipe.');
    }

    /**
     * O cadastro é do usuário se casar pelo CPF do currículo ou pelo e-mail
     * da conta — mesmo critério da listagem.
     */
    private function ownsService(ServiceProvider $service): bool
    {
        $user = auth()->user();

        return $this->services->belongsToCandidate(
            $service,
            $user->email,
            $this->profileCpf($this->service->forUser($user))
        );
    }

    // ── Conta ──────────────────────────────────────────────────

    /**
     * Troca de senha pelo próprio candidato, sem passar pelo fluxo de
     * recuperação por e-mail. Exige a senha atual.
     */
    public function updateSenha(UpdatePasswordRequest $request, UserService $users)
    {
        $users->changePassword($request->user(), $request->input('password'));

        return back()->with('success', 'Senha alterada com sucesso!');
    }

    // ── Eventos ────────────────────────────────────────────────

    public function inscreverEvento(Request $request, Event $event)
    {
        // A listagem já esconde estes, mas o POST chega por id e não pode
        // depender dela -- mesma regra da inscrição pública.
        if ($event->registrationsClosed() || $event->isPrivate()) {
            return back()->with('error', 'Este evento não está mais recebendo inscrições.');
        }

        if ($event->isFull()) {
            return back()->with('error', 'As vagas para este evento estão esgotadas.');
        }

        $user   = auth()->user();
        $perfil = $this->service->forUser($user);

        $cpf = $this->profileCpf($perfil);

        $jaInscrito = EventParticipant::where('event_id', $event->id)
            ->where(fn($q) => $this->matchUser($q, $user, $cpf))
            ->exists();

        if ($jaInscrito) {
            return back()->with('info', 'Você já está inscrito neste evento.');
        }

        EventParticipant::create([
            'event_id' => $event->id,
            'name'     => $perfil->name ?? $user->name,
            'email'    => $user->email,
            'cpf'      => $cpf,
            'whatsapp' => $perfil->phone ?? null,
        ]);

        return redirect()->to(route('portal.usuario') . '#meus-eventos')->with('success', 'Inscrição realizada com sucesso!');
    }

    public function cancelarEvento(Event $event)
    {
        // Cancelar apaga a inscrição e, com ela, a presença e o certificado.
        if ($event->isCompleted()) {
            return back()->with('error', 'Não é possível cancelar a inscrição de um evento já concluído.');
        }

        $this->findParticipant($event)->delete();

        return redirect()->route('portal.usuario')->with('success', 'Inscrição cancelada.');
    }

    /**
     * Certificado do próprio candidato (PDF inline). Reconhece o participante
     * pelo e-mail OU CPF do usuário logado, e apenas para eventos concluídos.
     */
    public function certificado(Event $event, \App\Services\CertificateService $certificates)
    {
        abort_unless($event->isCompleted(), 403, 'Certificado disponível apenas para eventos concluídos.');

        $participant = $this->findParticipant($event);

        abort_unless($participant->hasFullAttendance(), 403, 'Certificado disponível apenas para quem teve presença em todos os dias do evento.');

        return $certificates->pdf($event, $participant)->stream($certificates->filename($participant->name));
    }

    /**
     * Currículo do usuário logado, exigindo que exista.
     */
    private function currentProfile(): JobSeeker
    {
        $perfil = $this->service->forUser(auth()->user());

        abort_if($perfil === null, 404, 'Você ainda não tem currículo cadastrado.');

        return $perfil;
    }

    /**
     * CPF do perfil normalizado (apenas dígitos), pois o JobSeeker guarda com
     * máscara e o EventParticipant guarda sem. Sem currículo, vale o CPF
     * informado no cadastro da conta.
     */
    private function profileCpf(?JobSeeker $perfil): ?string
    {
        $digits = Document::digits($perfil->cpf ?? null);

        if ($digits === '') {
            $digits = Document::digits(auth()->user()->cpf);
        }

        return $digits !== '' ? $digits : null;
    }

    /**
     * Fecho de query que casa um participante pelo e-mail OU CPF do usuário.
     */
    private function matchUser($query, $user, ?string $cpf): void
    {
        $query->where('email', $user->email);
        if ($cpf) {
            $query->orWhere('cpf', $cpf);
        }
    }

    /**
     * Localiza o participante do evento correspondente ao usuário logado,
     * pelo e-mail OU CPF do perfil.
     */
    private function findParticipant(Event $event): EventParticipant
    {
        $user = auth()->user();

        return EventParticipant::where('event_id', $event->id)
            ->where(fn($q) => $this->matchUser($q, $user, $this->profileCpf($this->service->forUser($user))))
            ->firstOrFail();
    }
}
