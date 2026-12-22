{{--
  Barra de topo do Portal da Empresa, com o menu da conta.
  Usada em portal/empresa/index e portal/empresa/talentos; CSS em partials/shell-styles.
  "Meus dados" e "Alterar senha" são modais do index: fora dele, viram links que
  abrem o index já com o modal aberto (#meus-dados / #alterar-senha).
--}}
@php
  $nomeEmpresa = auth()->user()->empresa?->razao_social ?? auth()->user()->name;
  $noPainel    = request()->routeIs('portal.empresa');
@endphp
<nav class="topbar">
  <a href="{{ route('home') }}" class="brand">
    <div class="brand-mark">EV</div>
    <div>Empreende Vitória
      <small style="display:block;font-size:11px;font-weight:600;opacity:.6;text-transform:uppercase;letter-spacing:.08em;font-family:'Lato',sans-serif">Portal da Empresa</small>
    </div>
  </a>
  <div class="topbar-right">
    <div class="user-menu" id="userMenu">
      <button type="button" class="user-chip user-chip-btn" id="userMenuToggle"
              aria-haspopup="true" aria-expanded="false">
        <div class="user-avatar"><i class="fas fa-building" style="font-size:12px"></i></div>
        <span class="user-chip-name">{{ $nomeEmpresa }}</span>
        <i class="fas fa-chevron-down user-chip-caret"></i>
      </button>

      <div class="dropdown" role="menu">
        <div class="dropdown-head">
          <strong>{{ $nomeEmpresa }}</strong>
          <span>{{ auth()->user()->email }}</span>
        </div>

        @if($noPainel)
          <button type="button" class="dropdown-item" role="menuitem" onclick="openModal('modal-dados-empresa')">
            <i class="fas fa-building"></i> Meus dados
          </button>
          <button type="button" class="dropdown-item" role="menuitem" onclick="openModal('modal-senha-empresa')">
            <i class="fas fa-key"></i> Alterar senha
          </button>
        @else
          <a href="{{ route('portal.empresa') }}#meus-dados" class="dropdown-item" role="menuitem">
            <i class="fas fa-building"></i> Meus dados
          </a>
          <a href="{{ route('portal.empresa') }}#alterar-senha" class="dropdown-item" role="menuitem">
            <i class="fas fa-key"></i> Alterar senha
          </a>
        @endif
        <a href="{{ $noPainel ? '' : route('portal.empresa') }}#vitrine" class="dropdown-item" role="menuitem">
          <i class="fas fa-store"></i> Minha vitrine
        </a>
        <a href="{{ route('portal.empresa.talentos') }}" class="dropdown-item" role="menuitem">
          <i class="fas fa-search"></i> Buscar talentos
        </a>

        <div class="dropdown-sep"></div>

        <form action="{{ route('empresa.logout') }}" method="POST">
          @csrf
          <button type="submit" class="dropdown-item danger" role="menuitem">
            <i class="fas fa-sign-out-alt"></i> Sair
          </button>
        </form>
      </div>
    </div>
  </div>
</nav>

<script>
  // ── Menu da conta (dropdown do nome da empresa) ──
  const userMenu       = document.getElementById('userMenu');
  const userMenuToggle = document.getElementById('userMenuToggle');

  function fecharUserMenu() {
    userMenu.classList.remove('open');
    userMenuToggle.setAttribute('aria-expanded', 'false');
  }

  userMenuToggle.addEventListener('click', function (e) {
    e.stopPropagation();
    const aberto = userMenu.classList.toggle('open');
    this.setAttribute('aria-expanded', aberto ? 'true' : 'false');
  });

  // Escolher uma opção fecha o menu (inclusive as que abrem modal).
  userMenu.querySelectorAll('.dropdown-item').forEach(item => {
    item.addEventListener('click', fecharUserMenu);
  });

  document.addEventListener('click', function (e) {
    if (!userMenu.contains(e.target)) fecharUserMenu();
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') fecharUserMenu();
  });
</script>
