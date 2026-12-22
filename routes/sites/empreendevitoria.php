<?php

/*
|--------------------------------------------------------------------------
| Rotas do site Empreende Vitória
|--------------------------------------------------------------------------
|
| Carregadas pelo App\Providers\SiteServiceProvider, que já aplica:
|   - prefixo de URL:   /empreendevitoria
|   - grupo middleware: web
|
| Portanto NÃO declare aqui prefixo de slug nem o middleware 'web'.
|
| Convenção: URLs em português (CLAUDE.md). Os NOMES das rotas (ex.:
| 'attendances.index') são mantidos como identificadores internos para não
| quebrar as chamadas route() espalhadas em views/controllers.
|
*/

use App\Http\Controllers\AccountCpfController;
use App\Http\Controllers\AssistedPasswordResetController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\Auth\EmpresaAuthController;
use App\Http\Controllers\Auth\UsuarioAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CitizenController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CpfBackfillController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\JobSeekerController;
use App\Http\Controllers\JobVacancyController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PortalAccountCpfController;
use App\Http\Controllers\PortalEmpresaController;
use App\Http\Controllers\PortalUsuarioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicAttendanceController;
use App\Http\Controllers\PublicCertificateController;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\ServiceProviderController;
use App\Http\Controllers\SpeakerController;
use App\Http\Controllers\TalentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
| Público
*/
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/agendamento/disponibilidade', [PublicAttendanceController::class, 'availability'])->name('public.attendance.availability');
Route::post('/agendamento', [PublicAttendanceController::class, 'store'])->middleware('throttle:formulario-publico')->name('public.attendance.store');
Route::get('/contato', [LandingController::class, 'contato'])->name('contato');
Route::get('/cursos', [LandingController::class, 'cursos'])->name('cursos');
Route::get('/eventos/convite/{event:share_token}', [PublicEventController::class, 'create'])->name('public.events.register');
Route::post('/eventos/convite/{event:share_token}', [PublicEventController::class, 'store'])->middleware('throttle:formulario-publico')->name('public.events.register.store');
Route::get('/certificados', [PublicCertificateController::class, 'index'])->middleware('throttle:20,1')->name('public.certificates');
Route::get('/certificados/{participant}/baixar', [PublicCertificateController::class, 'download'])->name('public.certificates.download');
Route::get('/certificados/palestrante/{event}/baixar', [PublicCertificateController::class, 'downloadSpeaker'])->name('public.certificates.speaker');
Route::get('/servicos', [LandingController::class, 'servicos'])->name('servicos');
Route::get('/empresas-locais', [LandingController::class, 'empresasLocais'])->name('empresas-locais');

/*
| Auth funcionário
*/
Route::get('/entrar', [AuthController::class, 'showLogin'])->name('login');
Route::post('/entrar', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.post');
Route::post('/sair', [AuthController::class, 'logout'])->name('logout');

/*
| Reset de senha
*/
// A redefinicao nao sai por e-mail: /esqueci-senha so orienta a procurar o
// atendimento, e o link de verdade e gerado por um funcionario em Cidadaos.
Route::get('/esqueci-senha', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::get('/redefinir-senha/atendimento/{token}', [AssistedPasswordResetController::class, 'show'])
    ->middleware('throttle:30,1')->name('password.assisted');
Route::post('/redefinir-senha/atendimento', [AssistedPasswordResetController::class, 'update'])
    ->middleware('throttle:5,1')->name('password.assisted.update');

/*
| Auth usuário (candidatos)
*/
Route::get('/entrar/usuario', [UsuarioAuthController::class, 'showLogin'])->name('usuario.login');
Route::post('/entrar/usuario', [UsuarioAuthController::class, 'login'])->middleware('throttle:login')->name('usuario.login.post');
Route::get('/cadastro/usuario', [UsuarioAuthController::class, 'showRegister'])->name('usuario.register');
Route::post('/cadastro/usuario', [UsuarioAuthController::class, 'register'])->middleware('throttle:cadastro')->name('usuario.register.post');
Route::post('/sair/usuario', [UsuarioAuthController::class, 'logout'])->name('usuario.logout');

/*
| Auth empresa
*/
Route::get('/entrar/empresa', [EmpresaAuthController::class, 'showLogin'])->name('empresa.login');
Route::post('/entrar/empresa', [EmpresaAuthController::class, 'login'])->middleware('throttle:login')->name('empresa.login.post');
Route::get('/cadastro/empresa', [EmpresaAuthController::class, 'showRegister'])->name('empresa.register');
Route::post('/cadastro/empresa', [EmpresaAuthController::class, 'register'])->middleware('throttle:cadastro')->name('empresa.register.post');
Route::post('/sair/empresa', [EmpresaAuthController::class, 'logout'])->name('empresa.logout');

/*
|--------------------------------------------------------------------------
| Portal do Funcionário (admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'check.user.type:funcionario'])->prefix('portal/funcionario')->group(function () {
    Route::get('/painel', [DashboardController::class, 'index'])->name('panel');
    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('reservas/disponibilidade', [BookingController::class, 'availability'])->name('bookings.availability');
    Route::resource('reservas', BookingController::class)->names('bookings')->parameters(['reservas' => 'booking']);
    Route::delete('reservas', [BookingController::class, 'destroyMultiple'])->name('bookings.destroyMultiple');

    Route::get('atendimentos/disponibilidade', [AttendanceController::class, 'availability'])->name('attendances.availability');
    Route::resource('atendimentos', AttendanceController::class)->names('attendances')->parameters(['atendimentos' => 'attendance']);
    Route::patch('atendimentos/{attendance}/concluir', [AttendanceController::class, 'complete'])->name('attendances.complete');

    Route::resource('prestadores', ServiceProviderController::class)->names('services')->parameters(['prestadores' => 'service']);

    Route::resource('vagas', JobVacancyController::class)->names('job-vacancies')->parameters(['vagas' => 'jobVacancy']);
    Route::post('vagas/{jobVacancy}/notificar', [JobVacancyController::class, 'notify'])->name('job-vacancies.notify');

    Route::resource('candidatos', JobSeekerController::class)->names('job-seekers')->parameters(['candidatos' => 'jobSeeker']);
    Route::get('candidatos/{jobSeeker}/curriculo', [JobSeekerController::class, 'curriculo'])->name('job-seekers.curriculo');

    // Cidadãos: lista consolidada por CPF (candidatos + atendidos)
    Route::get('cidadaos', [CitizenController::class, 'index'])->name('citizens.index');
    Route::get('cidadaos/{uuid}/editar', [CitizenController::class, 'edit'])->name('citizens.edit');
    // Gerar link de senha e ativar conta sao, na pratica, poder entrar na conta
    // de um cidadao -- nao bastam a 'auth' + tipo de conta do grupo.
    Route::post('cidadaos/{uuid}/link-senha', [CitizenController::class, 'passwordLink'])
        ->middleware('can:gerar-link-senha')->name('citizens.password-link');
    Route::post('cidadaos/{uuid}/ativar-conta', [CitizenController::class, 'activateAccount'])
        ->middleware('can:gerar-link-senha')->name('citizens.account.activate');
    // Contas do portal sem CPF: gravar o CPF e o passo que libera o link de
    // senha, entao exige a mesma permissao.
    Route::get('contas-sem-cpf', [AccountCpfController::class, 'index'])
        ->middleware('can:gerar-link-senha')->name('account-cpf.index');
    Route::post('contas-sem-cpf/{user}', [AccountCpfController::class, 'store'])
        ->middleware('can:gerar-link-senha')->name('account-cpf.store');
    Route::put('cidadaos/{uuid}', [CitizenController::class, 'update'])->name('citizens.update');
    Route::get('cidadaos/{uuid}', [CitizenController::class, 'show'])->name('citizens.show');

    // Empresas: lista consolidada por CNPJ (cadastradas + com vagas publicadas)
    Route::get('empresas', [CompanyController::class, 'index'])->name('companies.index');
    Route::get('empresas/{empresa}/editar', [CompanyController::class, 'editEmpresa'])->name('companies.empresa.edit');
    Route::put('empresas/{empresa}', [CompanyController::class, 'updateEmpresa'])->name('companies.empresa.update');
    Route::post('empresas/{empresa}/link-senha', [CompanyController::class, 'passwordLink'])
        ->middleware('can:gerar-link-senha')->name('companies.password-link');
    Route::patch('empresas/{empresa}/status', [CompanyController::class, 'toggleEmpresa'])->name('companies.empresa.toggle');
    Route::get('empresas/{uuid}', [CompanyController::class, 'show'])->name('companies.show');

    // Habilitar/desabilitar vaga (controle interno)
    Route::patch('vagas/{jobVacancy}/status', [JobVacancyController::class, 'toggleStatus'])->name('job-vacancies.toggle');

    Route::get('vagas/{jobVacancy}/candidatos', [JobApplicationController::class, 'applicants'])->name('job-vacancies.applicants');
    Route::patch('candidaturas/{application}/status', [JobApplicationController::class, 'updateStatus'])->name('job-applications.status');

    Route::resource('eventos', EventController::class)->names('events')->parameters(['eventos' => 'event']);
    Route::post('eventos/{event}/participantes', [EventController::class, 'storeParticipant'])->name('events.participants.store');
    Route::put('eventos/{event}/participantes/{participant}', [EventController::class, 'updateParticipant'])->name('events.participants.update');
    Route::delete('eventos/{event}/participantes/{participant}', [EventController::class, 'destroyParticipant'])->name('events.participants.destroy');
    Route::patch('eventos/{event}/participantes/{participant}/presenca', [EventController::class, 'toggleAttendance'])->name('events.participants.attendance');
    Route::get('eventos/{event}/pdf', [EventController::class, 'pdf'])->name('events.pdf');
    Route::patch('eventos/{event}/status', [EventController::class, 'updateStatus'])->name('events.status');
    Route::patch('eventos/{event}/link', [EventController::class, 'regenerateLink'])->name('events.link.regenerate');
    Route::get('eventos/{event}/participantes/{participant}/certificado', [EventController::class, 'certificate'])->name('events.certificate');
    Route::get('eventos/{event}/palestrante/certificado', [EventController::class, 'speakerCertificate'])->name('events.speaker-certificate');

    Route::resource('palestrantes', SpeakerController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->names('speakers')->parameters(['palestrantes' => 'speaker']);
    Route::post('palestrantes/cadastro-rapido', [SpeakerController::class, 'quickStore'])->name('speakers.quick-store');

    Route::middleware(['can:admin-only'])->group(function () {
        Route::resource('equipe', UserController::class)->names('users')->parameters(['equipe' => 'user']);
        Route::get('auditoria', [AuditController::class, 'index'])->name('audit.index');

        // TEMPORÁRIO: preenche users.cpf das contas antigas em servidor sem SSH.
        // Remover junto com CpfBackfillController e a view cpf-backfill.
        Route::get('backfill-cpf', [CpfBackfillController::class, 'index'])->name('cpf.backfill');
        Route::post('backfill-cpf', [CpfBackfillController::class, 'run'])->name('cpf.backfill.run');
    });
});

/*
|--------------------------------------------------------------------------
| Portal do Usuário (candidato/cidadão)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'check.user.type:usuario', 'account.cpf'])->group(function () {
    // Contas anteriores a agosto/2026 nao tem CPF; o middleware account.cpf
    // manda para ca antes de qualquer outra tela do portal.
    Route::get('/portal/usuario/cpf', [PortalAccountCpfController::class, 'show'])->name('portal.usuario.cpf');
    Route::post('/portal/usuario/cpf', [PortalAccountCpfController::class, 'store'])->name('portal.usuario.cpf.store');

    Route::get('/portal/usuario', [PortalUsuarioController::class, 'index'])->name('portal.usuario');

    // CRUD de currículo
    Route::get('/portal/usuario/curriculo/criar', [PortalUsuarioController::class, 'createCurriculo'])->name('portal.usuario.curriculo.create');
    Route::post('/portal/usuario/curriculo', [PortalUsuarioController::class, 'storeCurriculo'])->name('portal.usuario.curriculo.store');
    Route::get('/portal/usuario/curriculo/editar', [PortalUsuarioController::class, 'editCurriculo'])->name('portal.usuario.curriculo.edit');
    Route::put('/portal/usuario/curriculo', [PortalUsuarioController::class, 'updateCurriculo'])->name('portal.usuario.curriculo.update');
    Route::delete('/portal/usuario/curriculo', [PortalUsuarioController::class, 'destroyCurriculo'])->name('portal.usuario.curriculo.destroy');
    // Consentimento para aparecer no banco de talentos do Portal da Empresa
    Route::patch('/portal/usuario/curriculo/visibilidade', [PortalUsuarioController::class, 'updateVisibilidade'])->name('portal.usuario.curriculo.visibility');

    // Cadastro de prestador de serviço (feito na página pública /servicos)
    Route::put('/portal/usuario/servicos/{service}', [PortalUsuarioController::class, 'updateServico'])->name('portal.usuario.servicos.update');

    // Conta
    Route::put('/portal/usuario/senha', [PortalUsuarioController::class, 'updateSenha'])->name('portal.usuario.senha.update');

    // Candidaturas a vagas
    Route::post('vagas/{jobVacancy}/candidatar', [JobApplicationController::class, 'store'])->name('job-vacancies.apply');
    Route::delete('vagas/{jobVacancy}/candidatar', [JobApplicationController::class, 'destroy'])->name('job-vacancies.unapply');

    // Inscrição em eventos
    Route::post('/portal/usuario/eventos/{event}/inscrever', [PortalUsuarioController::class, 'inscreverEvento'])->name('portal.usuario.eventos.inscrever');
    Route::delete('/portal/usuario/eventos/{event}/cancelar', [PortalUsuarioController::class, 'cancelarEvento'])->name('portal.usuario.eventos.cancelar');
    Route::get('/portal/usuario/eventos/{event}/certificado', [PortalUsuarioController::class, 'certificado'])->name('portal.usuario.eventos.certificado');
});

/*
|--------------------------------------------------------------------------
| Portal da Empresa (empregador)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'check.user.type:empresa'])->group(function () {
    Route::get('/portal/empresa', [PortalEmpresaController::class, 'index'])->name('portal.empresa');

    // CRUD de vagas
    Route::get('/portal/empresa/vagas/criar', [PortalEmpresaController::class, 'createVaga'])->name('portal.empresa.vagas.create');
    Route::post('/portal/empresa/vagas', [PortalEmpresaController::class, 'storeVaga'])->name('portal.empresa.vagas.store');
    Route::get('/portal/empresa/vagas/{vaga}/editar', [PortalEmpresaController::class, 'editVaga'])->name('portal.empresa.vagas.edit');
    Route::put('/portal/empresa/vagas/{vaga}', [PortalEmpresaController::class, 'updateVaga'])->name('portal.empresa.vagas.update');
    Route::delete('/portal/empresa/vagas/{vaga}', [PortalEmpresaController::class, 'destroyVaga'])->name('portal.empresa.vagas.destroy');
    Route::patch('/portal/empresa/vagas/{vaga}/encerrar', [PortalEmpresaController::class, 'encerrarVaga'])->name('portal.empresa.vagas.encerrar');

    // Candidaturas
    Route::get('vagas/{jobVacancy}/candidatos', [JobApplicationController::class, 'applicants'])->name('job-vacancies.applicants');
    Route::patch('/portal/empresa/candidaturas/{application}/status', [JobApplicationController::class, 'updateStatus'])->name('empresa.job-applications.status');

    // Perfil do candidato (somente-leitura para empresa)
    Route::get('/portal/empresa/candidatos/{jobSeeker}', [PortalEmpresaController::class, 'showCandidato'])->name('portal.empresa.candidato.show');

    // Banco de talentos: só currículos que o candidato deixou visíveis
    Route::get('/portal/empresa/talentos', [TalentController::class, 'index'])->name('portal.empresa.talentos');
    Route::get('/portal/empresa/talentos/{id}', [TalentController::class, 'show'])->name('portal.empresa.talentos.show');

    // Cadastro da vitrine (feito na página pública /empresas-locais)
    Route::put('/portal/empresa/vitrine/{service}', [PortalEmpresaController::class, 'updateServico'])->name('portal.empresa.servicos.update');

    // Conta
    Route::put('/portal/empresa/dados', [PortalEmpresaController::class, 'updateDados'])->name('portal.empresa.dados.update');
    Route::put('/portal/empresa/senha', [PortalEmpresaController::class, 'updateSenha'])->name('portal.empresa.senha.update');
});
