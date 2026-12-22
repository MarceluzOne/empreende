<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<link rel="icon" type="image/png" href="{{ asset('assets/Marca-Empreende-Vitoria_negativada.png') }}">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Banco de Talentos — Empreende Vitória</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  :root{
    --brand:#0763A0;--brand-deep:#044a7a;--brand-soft:#e8f1f9;
    --yellow:#ffc52d;--ink:#0c1822;--ink-soft:#38475a;--muted:#6c7a8a;
    --paper:#ffffff;--cream:#f3f6fa;--line:rgba(12,24,34,.08);
    --shadow-sm:0 1px 2px rgba(12,24,34,.06),0 2px 8px rgba(12,24,34,.04);
    --shadow-md:0 8px 28px rgba(12,24,34,.10);--radius:14px;
  }
  *{box-sizing:border-box;margin:0;padding:0}
  body{font-family:'Lato',system-ui,sans-serif;color:var(--ink);background:var(--cream);min-height:100vh;-webkit-font-smoothing:antialiased}
  a{color:inherit;text-decoration:none}

  @include('portal.empresa.partials.shell-styles')

  /* ── Conteúdo (mesmo padrão das seções do portal) ── */
  .content{max-width:1200px;margin:0 auto;padding:40px 32px}
  .section{margin-bottom:48px}
  .section-header{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:20px;flex-wrap:wrap}
  .section-title{font-family:'Plus Jakarta Sans',sans-serif;font-size:20px;font-weight:800;color:var(--ink);display:flex;align-items:center;gap:10px}
  .section-title i{width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,var(--brand),var(--brand-deep));color:#fff;display:grid;place-items:center;font-size:14px;flex-shrink:0}
  .section-hint{font-size:13px;color:var(--muted)}

  .btn-sm{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:999px;font-size:13px;font-weight:700;border:none;cursor:pointer;transition:background .15s,transform .1s;white-space:nowrap}
  .btn-sm:hover{transform:translateY(-1px)}
  .btn-brand{background:var(--brand);color:#fff}
  .btn-brand:hover{background:var(--brand-deep)}
  .btn-outline{background:transparent;color:var(--brand);border:1.5px solid var(--brand)}
  .btn-outline:hover{background:var(--brand-soft)}
  .btn-ghost{background:transparent;color:var(--muted);border:1.5px solid var(--line)}
  .btn-ghost:hover{background:var(--paper)}

  /* ── Filtros de busca ── */
  .search-card{background:var(--paper);border:1px solid var(--line);border-radius:18px;padding:20px;margin-bottom:20px;display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end}
  .search-field{flex:1 1 280px}
  .search-field.small{flex:0 1 240px}
  .search-field label{display:block;font-size:13px;font-weight:700;color:var(--ink);margin-bottom:6px}
  .form-control{width:100%;padding:10px 14px;border:1.5px solid var(--line);border-radius:10px;font-size:14px;font-family:'Lato',sans-serif;color:var(--ink);background:var(--paper);outline:none;transition:border-color .15s,box-shadow .15s}
  .form-control:focus{border-color:var(--brand);box-shadow:0 0 0 3px rgba(7,99,160,.1)}
  .search-actions{display:flex;gap:8px}
  .search-actions .btn-sm{padding:10px 18px}

  .alert-error{background:#fee2e2;border:1px solid #fca5a5;color:#991b1b;border-radius:10px;padding:12px 18px;margin-bottom:20px;font-size:14px;font-weight:600;display:flex;align-items:center;gap:8px}
  .results-info{font-size:14px;color:var(--muted);margin-bottom:16px}
  .results-info strong{color:var(--ink)}

  /* ── Cards de candidatos ── */
  .cards-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px}
  .talent-card{background:var(--paper);border:1px solid var(--line);border-radius:18px;padding:20px;display:flex;flex-direction:column;gap:12px;transition:transform .15s,box-shadow .15s}
  .talent-card:hover{transform:translateY(-2px);box-shadow:var(--shadow-md)}
  .talent-top{display:flex;align-items:center;gap:12px}
  .talent-avatar{width:46px;height:46px;border-radius:14px;background:linear-gradient(135deg,var(--brand),var(--brand-deep));color:#fff;display:grid;place-items:center;font-size:18px;flex-shrink:0}
  .talent-identity{min-width:0}
  .talent-name{font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:15px;color:var(--ink);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
  .talent-role{font-size:13px;color:var(--muted)}
  .talent-tags{display:flex;flex-wrap:wrap;gap:6px}
  .talent-tag{display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:700;padding:4px 10px;border-radius:999px;background:var(--cream);color:var(--muted)}
  .talent-tag i{color:var(--brand);font-size:10px}
  .talent-card > .btn-sm{align-self:flex-start;margin-top:auto}

  .empty-state{text-align:center;padding:40px 20px;color:var(--muted);background:var(--paper);border:1px solid var(--line);border-radius:18px}
  .empty-state i{font-size:40px;margin-bottom:12px;opacity:.4}
  .empty-state p{font-size:14px;line-height:1.6}

  /* ── Paginação ── */
  .pager{display:flex;justify-content:center;align-items:center;gap:12px;margin-top:28px;font-size:14px;color:var(--muted);flex-wrap:wrap}
  .pager .disabled{opacity:.4;pointer-events:none}

  /* ── Modal do currículo: cabeçalho e rodapé fixos, só o corpo rola ── */
  .modal-backdrop{display:none;position:fixed;inset:0;background:rgba(12,24,34,.45);z-index:100;align-items:center;justify-content:center;padding:20px;backdrop-filter:blur(3px)}
  .modal-backdrop.open{display:flex}
  .modal{background:var(--cream);border-radius:20px;width:100%;max-width:820px;max-height:90vh;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 24px 60px rgba(12,24,34,.22);animation:modalIn .2s ease}
  @keyframes modalIn{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
  .modal-header{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:18px 24px;border-bottom:1px solid var(--line);background:var(--paper);flex-shrink:0}
  .modal-title{font-family:'Plus Jakarta Sans',sans-serif;font-size:18px;font-weight:800;color:var(--ink);min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
  .modal-close{width:34px;height:34px;border-radius:50%;border:none;background:var(--cream);color:var(--muted);cursor:pointer;font-size:16px;display:grid;place-items:center;transition:background .15s,color .15s;flex-shrink:0}
  .modal-close:hover{background:#fee2e2;color:#991b1b}
  .modal-body{flex:1;min-height:0;overflow-y:auto;padding:24px}
  .modal-footer{display:flex;justify-content:flex-end;padding:14px 24px;border-top:1px solid var(--line);background:var(--paper);flex-shrink:0}
  .modal-status{text-align:center;padding:48px 20px;color:var(--muted);font-size:14px}
  .modal-status i{font-size:36px;opacity:.4;display:block;margin-bottom:12px}

  @include('portal.empresa.partials.resume-styles')

  @media(max-width:768px){
    .content{padding:24px 16px}
    .cards-grid{grid-template-columns:1fr}
    .search-field.small{flex:1 1 100%}
    .modal-backdrop{padding:12px}
    .modal-body{padding:16px}
  }
</style>
</head>
<body>

@include('portal.empresa.partials.topbar')

@include('portal.empresa.partials.hero', ['stats' => $stats])

<div class="content">

  @if($errors->any())
    <div class="alert-error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
  @endif

  @php $filtrando = request()->filled('q') || request()->filled('area'); @endphp

  {{-- Banco de Talentos (no lugar de "Minhas Vagas" do portal) --}}
  <div class="section">
    <div class="section-header">
      <div class="section-title"><i class="fas fa-search"></i> Banco de Talentos</div>
      <span class="section-hint">Só aparecem candidatos que deixaram o currículo visível para empresas.</span>
    </div>

    <form method="GET" action="{{ route('portal.empresa.talentos') }}" class="search-card">
      <div class="search-field">
        <label for="q">Nome ou cargo</label>
        <input type="search" id="q" name="q" class="form-control" maxlength="100"
               placeholder="Ex.: Maria, auxiliar administrativo, vendedor..." value="{{ request('q') }}">
      </div>
      <div class="search-field small">
        <label for="area">Área de interesse</label>
        <select id="area" name="area" class="form-control">
          <option value="">Todas as áreas</option>
          @foreach($interestAreas as $area)
            <option value="{{ $area }}" @selected(request('area') === $area)>{{ $area }}</option>
          @endforeach
        </select>
      </div>
      <div class="search-actions">
        <button type="submit" class="btn-sm btn-brand"><i class="fas fa-search"></i> Buscar</button>
        @if($filtrando)
          <a href="{{ route('portal.empresa.talentos') }}" class="btn-sm btn-ghost"><i class="fas fa-times"></i> Limpar</a>
        @endif
      </div>
    </form>

    @if($talentos->isEmpty())
      <div class="empty-state">
        <i class="fas fa-user-slash"></i>
        <p>
          Nenhum currículo encontrado.
          @if($filtrando)
            <br>Tente outro nome, cargo ou área.
          @endif
        </p>
      </div>
    @else
      <div class="results-info">
        <strong>{{ $talentos->total() }}</strong>
        {{ $talentos->total() === 1 ? 'currículo encontrado' : 'currículos encontrados' }}
      </div>

      <div class="cards-grid">
        @foreach($talentos as $talento)
          <div class="talent-card">
            <div class="talent-top">
              <div class="talent-avatar"><i class="fas fa-user-tie"></i></div>
              <div class="talent-identity">
                <div class="talent-name">{{ $talento->name }}</div>
                <div class="talent-role">{{ $talento->job_function ?: 'Cargo não informado' }}</div>
              </div>
            </div>

            @if($talento->interest_area || $talento->city || $talento->experience)
              <div class="talent-tags">
                @if($talento->interest_area)
                  <span class="talent-tag"><i class="fas fa-tag"></i>{{ $talento->interest_area }}</span>
                @endif
                @if($talento->city)
                  <span class="talent-tag"><i class="fas fa-map-marker-alt"></i>{{ $talento->city }}{{ $talento->state ? ', '.$talento->state : '' }}</span>
                @endif
                @if($talento->experience)
                  <span class="talent-tag"><i class="fas fa-briefcase"></i>{{ $talento->experience }}</span>
                @endif
              </div>
            @endif

            <button type="button" class="btn-sm btn-outline"
                    data-url="{{ route('portal.empresa.talentos.show', $talento->id) }}"
                    data-name="{{ $talento->name }}"
                    onclick="abrirCurriculo(this)">
              <i class="fas fa-id-card"></i> Ver currículo
            </button>
          </div>
        @endforeach
      </div>

      @if($talentos->hasPages())
        <nav class="pager" aria-label="Paginação">
          <a href="{{ $talentos->previousPageUrl() }}" class="btn-sm btn-ghost {{ $talentos->onFirstPage() ? 'disabled' : '' }}">
            <i class="fas fa-chevron-left"></i> Anterior
          </a>
          <span>Página {{ $talentos->currentPage() }} de {{ $talentos->lastPage() }}</span>
          <a href="{{ $talentos->nextPageUrl() }}" class="btn-sm btn-ghost {{ $talentos->hasMorePages() ? '' : 'disabled' }}">
            Próxima <i class="fas fa-chevron-right"></i>
          </a>
        </nav>
      @endif
    @endif
  </div>

</div>

{{-- ── Modal: currículo, carregado só quando a empresa pede ── --}}
<div class="modal-backdrop" id="modal-curriculo">
  <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modal-curriculo-title">
    <div class="modal-header">
      <div class="modal-title" id="modal-curriculo-title">
        <i class="fas fa-id-card" style="color:var(--brand);margin-right:8px"></i><span id="modal-curriculo-nome">Currículo</span>
      </div>
      <button type="button" class="modal-close" onclick="fecharCurriculo()" aria-label="Fechar"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal-body" id="modal-curriculo-body"></div>
    <div class="modal-footer">
      <button type="button" class="btn-sm btn-ghost" onclick="fecharCurriculo()">Fechar</button>
    </div>
  </div>
</div>

<script>
  const modalCurriculo = document.getElementById('modal-curriculo');
  const corpoCurriculo = document.getElementById('modal-curriculo-body');
  let pedidoAtual = 0;

  function estadoCurriculo(icone, texto) {
    const div = document.createElement('div');
    div.className = 'modal-status';
    div.innerHTML = '<i class="fas ' + icone + '"></i>';
    div.appendChild(document.createTextNode(texto));
    corpoCurriculo.replaceChildren(div);
  }

  function abrirCurriculo(botao) {
    const pedido = ++pedidoAtual;

    document.getElementById('modal-curriculo-nome').textContent = botao.dataset.name || 'Currículo';
    estadoCurriculo('fa-spinner fa-spin', 'Carregando currículo...');
    modalCurriculo.classList.add('open');
    document.body.style.overflow = 'hidden';

    fetch(botao.dataset.url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' } })
      .then(function (resposta) {
        if (resposta.status === 404) throw new Error('Este currículo não está mais disponível.');
        if (!resposta.ok || resposta.redirected) throw new Error('Não foi possível carregar o currículo. Atualize a página e tente novamente.');
        return resposta.text();
      })
      .then(function (html) {
        if (pedido !== pedidoAtual) return; // outro currículo foi aberto ou o modal fechou
        corpoCurriculo.innerHTML = html;
        corpoCurriculo.scrollTop = 0;
      })
      .catch(function (erro) {
        if (pedido !== pedidoAtual) return;
        estadoCurriculo('fa-exclamation-circle', erro.message);
      });
  }

  function fecharCurriculo() {
    pedidoAtual++;
    modalCurriculo.classList.remove('open');
    document.body.style.overflow = '';
  }

  modalCurriculo.addEventListener('click', function (e) {
    if (e.target === modalCurriculo) fecharCurriculo();
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && modalCurriculo.classList.contains('open')) fecharCurriculo();
  });
</script>
</body>
</html>
