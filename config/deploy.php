<?php

/*
|--------------------------------------------------------------------------
| Conferência do deploy (tela Sistema → Versão)
|--------------------------------------------------------------------------
|
| O servidor é atualizado por FTP, arquivo a arquivo, e já ficou com arquivos
| de versões diferentes sem que nada avisasse. O script deploy/build.ps1 gera
| o deploy-manifest.json (commit + assinatura de cada arquivo) e a tela
| compara esse manifesto com o que de fato está no servidor.
|
*/

return [

    // Quem enxerga a tela. Lista no .env, e não papel ou permissão no banco:
    // a tela de Equipe oferece todos os papéis existentes, então um papel
    // novo poderia ser dado a qualquer admin por outro admin. Daqui, só quem
    // edita o .env (pelo FTP) muda a lista. Vários e-mails: separar por vírgula.
    'allowed_emails' => array_values(array_filter(array_map(
        fn ($email) => strtolower(trim($email)),
        explode(',', (string) env('SISTEMA_VERSAO_USUARIOS', ''))
    ))),

    // Gerado pelo deploy/build.ps1; sobe para a raiz do Laravel no servidor.
    'manifest_path' => base_path('deploy-manifest.json'),

    // Pastas varridas atrás de arquivos que sobraram de versões antigas
    // (apagados no git, mas ainda no servidor).
    'scanned_dirs' => ['app', 'config', 'lang', 'resources', 'routes'],

];
