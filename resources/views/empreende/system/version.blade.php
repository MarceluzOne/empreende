{{--
    Sistema → Versão: confere os arquivos do servidor contra o deploy-manifest.json
    gerado pelo deploy/build.ps1. Só para os e-mails de SISTEMA_VERSAO_USUARIOS.
--}}
@extends('layouts.app')

@section('title', 'Versão do sistema - Empreende Vitória')

@php
    $groups = $report ? [
        ['items' => $report['different'], 'icon' => 'fa-file-pen',    'tone' => 'red',
         'title' => 'Diferentes da versão',
         'help'  => 'O arquivo no servidor não é o desta versão. Suba de novo a partir da pasta de deploy.'],
        ['items' => $report['missing'],   'icon' => 'fa-file-circle-xmark', 'tone' => 'red',
         'title' => 'Faltando no servidor',
         'help'  => 'A versão tem o arquivo, mas ele não está no servidor. Suba a partir da pasta de deploy.'],
        ['items' => $report['extra'],     'icon' => 'fa-file-circle-plus',  'tone' => 'amber',
         'title' => 'Sobrando no servidor',
         'help'  => 'Estão no servidor, mas não nesta versão (provavelmente apagados no git). Confira e apague pelo FTP.'],
    ] : [];
    $problems = $report ? count($report['different']) + count($report['missing']) : 0;
    $extras   = $report ? count($report['extra']) : 0;
@endphp

@section('content')
<div>
    <div class="flex items-start justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Versão do sistema</h1>
            <p class="text-sm text-gray-400 mt-0.5">Confere se os arquivos do servidor são os da versão do último deploy.</p>
        </div>
    </div>

    @if(session('ok'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 mb-4 text-sm">
            <i class="fas fa-circle-check mr-1"></i> {{ session('ok') }}
        </div>
    @endif

    @if($warning)
        <div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-xl px-4 py-3 mb-6 text-sm flex items-start gap-2">
            <i class="fas fa-triangle-exclamation mt-0.5"></i>
            <span>{{ $warning }}</span>
        </div>
    @else
        {{-- Resultado --}}
        <div class="rounded-2xl border p-6 mb-6 flex items-start gap-4
            {{ $problems ? 'bg-red-50 border-red-200' : 'bg-green-50 border-green-200' }}">
            <div class="w-12 h-12 rounded-full flex items-center justify-center shrink-0
                {{ $problems ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }}">
                <i class="fas {{ $problems ? 'fa-circle-xmark' : 'fa-circle-check' }} text-xl"></i>
            </div>
            <div class="min-w-0">
                <h2 class="text-lg font-bold {{ $problems ? 'text-red-800' : 'text-green-800' }}">
                    @if($problems)
                        {{ $problems }} arquivo(s) não batem com a versão {{ $report['version']['commit_short'] }}
                    @else
                        Servidor atualizado
                    @endif
                </h2>
                <p class="text-sm {{ $problems ? 'text-red-700' : 'text-green-700' }} mt-0.5">
                    {{ $report['total'] }} arquivos conferidos.
                    @if($extras)
                        {{ $extras }} arquivo(s) sobrando — veja abaixo.
                    @endif
                </p>
            </div>
        </div>

        {{-- Versão --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
            <h2 class="text-base font-bold text-gray-700 flex items-center gap-2 mb-4">
                <i class="fas fa-code-branch text-blue-500"></i> Versão do último deploy
            </h2>
            <dl class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div>
                    <dt class="text-gray-400 text-xs uppercase tracking-wider">Commit</dt>
                    <dd class="font-mono font-bold text-gray-800">{{ $report['version']['commit_short'] }}</dd>
                    <dd class="text-gray-500 text-xs mt-0.5 break-words">{{ $report['version']['subject'] }}</dd>
                </div>
                <div>
                    <dt class="text-gray-400 text-xs uppercase tracking-wider">Data do commit</dt>
                    <dd class="text-gray-800">{{ $report['version']['committed_at'] ? \Illuminate\Support\Carbon::parse($report['version']['committed_at'])->format('d/m/Y H:i') : '—' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-400 text-xs uppercase tracking-wider">Pacote gerado em</dt>
                    <dd class="text-gray-800">{{ $report['version']['generated_at'] ? \Illuminate\Support\Carbon::parse($report['version']['generated_at'])->format('d/m/Y H:i') : '—' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Listas de diferenças --}}
        @foreach($groups as $group)
            @if(count($group['items']))
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
                    <h2 class="text-base font-bold text-gray-700 flex items-center gap-2 mb-1">
                        <i class="fas {{ $group['icon'] }} text-{{ $group['tone'] }}-500"></i>
                        {{ $group['title'] }} ({{ count($group['items']) }})
                    </h2>
                    <p class="text-xs text-gray-400 mb-4">{{ $group['help'] }}</p>
                    <ul class="space-y-1 max-h-72 overflow-y-auto">
                        @foreach($group['items'] as $path)
                            <li class="font-mono text-xs text-gray-700 bg-gray-50 border border-gray-100 rounded-lg px-3 py-2 break-all">{{ $path }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        @endforeach

        @php $release = $report['release']; @endphp

        {{-- O que entrou nesta versão --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
            <h2 class="text-base font-bold text-gray-700 flex items-center gap-2 mb-1">
                <i class="fas fa-list-check text-blue-500"></i> O que entrou nesta versão
            </h2>
            <p class="text-xs text-gray-400 mb-4">
                @if($release['from_short'])
                    Tudo o que mudou desde a versão {{ $release['from_short'] }}, a última publicada antes deste deploy.
                @else
                    Este manifesto foi gerado antes de o deploy registrar o que mudou.
                @endif
            </p>
            @include('system.partials.change-list', ['changes' => $release['changes']])
        </div>

        {{-- Arquivos deste deploy --}}
        @php
            $statusLabels = ['A' => ['Novo', 'green'], 'M' => ['Alterado', 'blue']];
            $sentCount    = count($release['uploaded']) + count($release['deleted']) + count($release['sql']);
        @endphp
        <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
            <button type="button" @click="open = ! open" class="w-full flex items-center justify-between text-left">
                <span>
                    <span class="text-base font-bold text-gray-700 flex items-center gap-2">
                        <i class="fas fa-upload text-blue-500"></i> Arquivos deste deploy
                    </span>
                    <span class="block text-xs text-gray-400 mt-1">
                        {{ count($release['uploaded']) }} enviado(s) · {{ count($release['deleted']) }} removido(s) · {{ count($release['sql']) }} script(s) SQL
                    </span>
                </span>
                <i class="fas fa-chevron-down text-gray-400 transition" :class="open && 'rotate-180'"></i>
            </button>

            <div x-show="open" x-cloak class="mt-4 space-y-4">
                @if($sentCount === 0)
                    <p class="text-sm text-gray-400">Nenhum arquivo do site mudou neste deploy.</p>
                @endif

                @if(count($release['sql']))
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">SQL rodado antes</p>
                        @foreach($release['sql'] as $path)
                            <p class="font-mono text-xs text-gray-700 bg-amber-50 border border-amber-100 rounded-lg px-3 py-2 mb-1 break-all">{{ $path }}</p>
                        @endforeach
                    </div>
                @endif

                @if(count($release['uploaded']))
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Enviados</p>
                        @foreach($release['uploaded'] as $file)
                            @php [$label, $tone] = $statusLabels[$file['status'] ?? ''] ?? ['Alterado', 'blue']; @endphp
                            <div class="flex items-center gap-2 bg-gray-50 border border-gray-100 rounded-lg px-3 py-2 mb-1">
                                <span class="shrink-0 text-[10px] font-bold px-1.5 py-0.5 rounded bg-{{ $tone }}-100 text-{{ $tone }}-700">{{ $label }}</span>
                                <span class="font-mono text-xs text-gray-700 break-all">{{ $file['path'] ?? '' }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if(count($release['deleted']))
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Removidos do servidor</p>
                        @foreach($release['deleted'] as $path)
                            <div class="flex items-center gap-2 bg-gray-50 border border-gray-100 rounded-lg px-3 py-2 mb-1">
                                <span class="shrink-0 text-[10px] font-bold px-1.5 py-0.5 rounded bg-red-100 text-red-700">Removido</span>
                                <span class="font-mono text-xs text-gray-700 break-all line-through">{{ $path }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Deploys anteriores --}}
        @if(count($release['history']))
            <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
                <button type="button" @click="open = ! open" class="w-full flex items-center justify-between text-left">
                    <span>
                        <span class="text-base font-bold text-gray-700 flex items-center gap-2">
                            <i class="fas fa-clock-rotate-left text-blue-500"></i> Deploys anteriores
                        </span>
                        <span class="block text-xs text-gray-400 mt-1">{{ count($release['history']) }} registrado(s)</span>
                    </span>
                    <i class="fas fa-chevron-down text-gray-400 transition" :class="open && 'rotate-180'"></i>
                </button>

                <div x-show="open" x-cloak class="mt-4 space-y-5">
                    @foreach($release['history'] as $past)
                        <div>
                            <p class="text-sm font-bold text-gray-700 mb-2">
                                {{ \Illuminate\Support\Carbon::parse($past['date'])->format('d/m/Y') }}
                                <span class="font-mono text-xs font-normal text-gray-400 ml-1">{{ substr($past['commit'] ?? '', 0, 7) }}</span>
                            </p>
                            @if(count($past['changes'] ?? []))
                                @include('system.partials.change-list', ['changes' => $past['changes']])
                            @else
                                <p class="text-sm text-gray-400">Primeira versão registrada — sem detalhamento do que entrou.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endif

    {{-- Limpar cache --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-base font-bold text-gray-700 flex items-center gap-2 mb-1">
            <i class="fas fa-broom text-blue-500"></i> Limpar cache
        </h2>
        <p class="text-sm text-gray-500 mb-4">
            Use depois de subir arquivos. Apaga as telas compiladas e os caches de configuração e rotas, que o
            Laravel recria sozinho no próximo acesso — substitui apagar <code>storage/framework/views</code> pelo FTP.
        </p>
        <form id="form-clear-cache" method="POST" action="{{ route('system.cache.clear') }}">
            @csrf
            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold">
                Limpar cache
            </button>
        </form>
    </div>
</div>

@include('partials.confirm-modal', [
    'id'      => 'confirm-clear-cache',
    'title'   => 'Limpar o cache?',
    'message' => 'As telas e os caches de configuração e rotas serão recriados no próximo acesso. O primeiro carregamento de cada tela pode ficar um pouco mais lento.',
    'icon'    => 'fa-broom',
    'tone'    => 'amber',
    'confirm' => 'Limpar cache',
])

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        ConfirmModal.guard(document.getElementById('form-clear-cache'), 'confirm-clear-cache');
    });
</script>
@endpush
@endsection
