{{--
    Lista do que entrou numa versão, a partir das mensagens de commit
    (assunto + bloco "Novidades:"), como o deploy/build.ps1 gravou no manifesto.

    Uso: @include('system.partials.change-list', ['changes' => $lista])
--}}
@php
    $types = [
        'feat'     => ['label' => 'Novidade',     'tone' => 'green', 'icon' => 'fa-star'],
        'fix'      => ['label' => 'Correção',     'tone' => 'amber', 'icon' => 'fa-wrench'],
        'refactor' => ['label' => 'Melhoria',     'tone' => 'blue',  'icon' => 'fa-gauge-high'],
        'perf'     => ['label' => 'Melhoria',     'tone' => 'blue',  'icon' => 'fa-gauge-high'],
        'docs'     => ['label' => 'Documentação', 'tone' => 'gray',  'icon' => 'fa-book'],
    ];
    $other = ['label' => 'Ajuste', 'tone' => 'gray', 'icon' => 'fa-circle-dot'];
@endphp

@if(count($changes) === 0)
    <p class="text-sm text-gray-400">Nenhuma alteração registrada.</p>
@else
    <ul class="space-y-3">
        @foreach($changes as $change)
            @php $type = $types[$change['type'] ?? ''] ?? $other; @endphp
            <li class="border border-gray-100 rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold
                        bg-{{ $type['tone'] }}-100 text-{{ $type['tone'] }}-700">
                        <i class="fas {{ $type['icon'] }}"></i> {{ $type['label'] }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-gray-800">{{ $change['title'] ?? '' }}</p>

                        @if(! empty($change['items']))
                            <ul class="mt-2 space-y-1 list-disc list-inside text-sm text-gray-600">
                                @foreach($change['items'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        @endif

                        <p class="mt-2 text-[11px] text-gray-400">
                            @if(! empty($change['scope'])) {{ $change['scope'] }} · @endif
                            {{ ! empty($change['date']) ? \Illuminate\Support\Carbon::parse($change['date'])->format('d/m/Y') : '' }}
                            · <span class="font-mono">{{ substr($change['commit'] ?? '', 0, 7) }}</span>
                        </p>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
@endif
