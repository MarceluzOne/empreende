{{-- Fragmento carregado por fetch() no modal de portal/empresa/talentos. --}}
@include('portal.empresa.partials.resume', [
    'waMessage' => "Olá, {$jobSeeker->name}! Vimos seu currículo no Empreende Vitória e gostaríamos de conversar sobre uma oportunidade.",
])
