{{--
  Banner do Portal da Empresa. Usado em portal/empresa/index e portal/empresa/talentos.
  Recebe $stats = ['vagas' => int, 'ativas' => int, 'candidaturas' => int]
  (EmpresaService::portalStats). O segundo botão leva à outra tela do par.
--}}
<div class="hero-banner">
  <div>
    <h1>Portal da <span>Empresa</span></h1>
    <p>Gerencie suas vagas e encontre os melhores talentos de Vitória de Santo Antão.</p>
    <div class="hero-actions">
      <a href="{{ route('portal.empresa.vagas.create') }}" class="btn-hero btn-hero-yellow">
        <i class="fas fa-plus"></i> Publicar nova vaga
      </a>
      @if(request()->routeIs('portal.empresa.talentos'))
        <a href="{{ route('portal.empresa') }}" class="btn-hero btn-hero-ghost">
          <i class="fas fa-briefcase"></i> Minhas vagas
        </a>
      @else
        <a href="{{ route('portal.empresa.talentos') }}" class="btn-hero btn-hero-ghost">
          <i class="fas fa-search"></i> Buscar talentos
        </a>
      @endif
    </div>
  </div>
  <div class="hero-stats">
    <div class="hero-stat">
      <div class="hero-stat-num">{{ $stats['vagas'] }}</div>
      <div class="hero-stat-label">Vagas publicadas</div>
    </div>
    <div class="hero-stat">
      <div class="hero-stat-num">{{ $stats['ativas'] }}</div>
      <div class="hero-stat-label">Vagas ativas</div>
    </div>
    <div class="hero-stat">
      <div class="hero-stat-num">{{ $stats['candidaturas'] }}</div>
      <div class="hero-stat-label">Candidaturas</div>
    </div>
  </div>
</div>
