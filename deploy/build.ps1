<#
.SYNOPSIS
    Monta a pasta de deploy (para o FileZilla) a partir de um COMMIT.

.DESCRIPTION
    Nunca copia da pasta de trabalho: exporta os arquivos do commit, então
    código sem commit não tem como ir junto. Compara a tag `producao` (última
    versão confirmada no servidor) com o commit de destino e gera, numa pasta
    ao lado do projeto:

      app/, resources/, ...    só os arquivos que mudaram, prontos para arrastar
      deploy-manifest.json     versão + assinatura de todos os arquivos do site,
                               lido pela tela Sistema → Versão
      _sql/                    scripts SQL novos (rodar ANTES, no phpMyAdmin)
      LEIA-ME.txt              o passo a passo, com o que apagar no servidor

.EXAMPLE
    powershell -ExecutionPolicy Bypass -File deploy\build.ps1

.EXAMPLE
    powershell -ExecutionPolicy Bypass -File deploy\build.ps1 -Desde producao -Ate main
#>
param(
    [string]$Desde = 'producao',
    [string]$Ate = 'main',
    [string]$Destino = ''
)

$ErrorActionPreference = 'Stop'
Set-StrictMode -Version 2
[Console]::OutputEncoding = [Text.Encoding]::UTF8

# Arquivos que o site usa no servidor — os mesmos que a tela confere.
$PadraoSite = '^(app|config|lang|resources|routes)/|^bootstrap/app\.php$|^composer\.(json|lock)$'
# Também sobem, mas ficam fora do manifesto (public/assets vive em /www no servidor).
$PadraoPublic = '^public/'
# Scripts de schema: rodar no phpMyAdmin, não sobem.
$PadraoSql = '^database/[^/]+\.sql$'

$Latin1 = [Text.Encoding]::GetEncoding(28591)
$Sha1 = [Security.Cryptography.SHA1]::Create()

function Invoke-Git {
    $saida = & git @args
    if ($LASTEXITCODE -ne 0) {
        throw "git $($args -join ' ') falhou (código $LASTEXITCODE)."
    }
    return $saida
}

function Test-GitAncestor([string]$Antigo, [string]$Novo) {
    & git merge-base --is-ancestor $Antigo $Novo
    return $LASTEXITCODE -eq 0
}

# Mesma conta do DeployVerificationService::hash(): SHA-1 com CRLF -> LF.
# Latin-1 mapeia byte a byte, então arquivos binários passam intactos.
function Get-DeployHash([string]$Arquivo) {
    $texto = $Latin1.GetString([IO.File]::ReadAllBytes($Arquivo)).Replace("`r`n", "`n")
    $hash = $Sha1.ComputeHash($Latin1.GetBytes($texto))
    return -join ($hash | ForEach-Object { $_.ToString('x2') })
}

function Copy-ToPackage([string]$Origem, [string]$Relativo, [string]$PastaDestino) {
    $alvo = Join-Path $PastaDestino ($Relativo -replace '/', '\')
    New-Item -ItemType Directory -Force -Path (Split-Path $alvo -Parent) | Out-Null
    Copy-Item -LiteralPath (Join-Path $Origem ($Relativo -replace '/', '\')) -Destination $alvo
}

function Write-Utf8([string]$Caminho, [string]$Texto, [bool]$Bom) {
    [IO.File]::WriteAllText($Caminho, $Texto, (New-Object Text.UTF8Encoding $Bom))
}

# ── Versões ───────────────────────────────────────────────────────────────
$raiz = (Invoke-Git rev-parse --show-toplevel).Trim()
$shaDe = (Invoke-Git rev-parse --verify "$Desde^{commit}").Trim()
$shaAte = (Invoke-Git rev-parse --verify "$Ate^{commit}").Trim()
$deCurto = $shaDe.Substring(0, 7)
$ateCurto = $shaAte.Substring(0, 7)

if (-not (Test-GitAncestor $shaDe $shaAte)) {
    throw "$Desde ($deCurto) não é anterior a $Ate ($ateCurto). Confira as tags antes de montar o deploy."
}

$avisos = New-Object System.Collections.Generic.List[string]
& git rev-parse --verify --quiet origin/main | Out-Null
if ($LASTEXITCODE -ne 0 -or -not (Test-GitAncestor $shaAte 'origin/main')) {
    $avisos.Add("O commit $ateCurto não está no origin/main. Faça o merge na main e o push antes de subir.")
}

if ($Destino -eq '') {
    $Destino = Join-Path (Split-Path $raiz -Parent) ("deploy-{0}-{1}" -f (Get-Date -Format 'yyyy-MM-dd'), $ateCurto)
}
if (Test-Path $Destino) {
    throw "A pasta $Destino já existe. Apague-a ou passe outra com -Destino."
}

# ── Classifica o que mudou ────────────────────────────────────────────────
$subir = New-Object System.Collections.Generic.List[string]
$apagar = New-Object System.Collections.Generic.List[string]
$sql = New-Object System.Collections.Generic.List[string]
$ignorados = New-Object System.Collections.Generic.List[string]

$mudancas = @(Invoke-Git -c core.quotepath=off diff --name-status --no-renames $shaDe $shaAte)
foreach ($linha in $mudancas) {
    if (-not $linha) { continue }
    $status, $caminho = $linha -split "`t", 2
    $doSite = ($caminho -match $PadraoSite) -or ($caminho -match $PadraoPublic)

    if ($doSite -and $status -eq 'D') { $apagar.Add($caminho) }
    elseif ($doSite) { $subir.Add($caminho) }
    elseif ($caminho -match $PadraoSql -and $status -ne 'D') { $sql.Add($caminho) }
    else { $ignorados.Add($caminho) }
}

# ── Exporta do commit (worktree temporária) e gera o manifesto ────────────
$temp = Join-Path $env:TEMP ("empreende-build-{0}-{1}" -f $ateCurto, (Get-Random))
Invoke-Git worktree add --quiet --detach $temp $shaAte | Out-Null

try {
    New-Item -ItemType Directory -Path $Destino | Out-Null
    foreach ($c in $subir) { Copy-ToPackage $temp $c $Destino }
    foreach ($c in $sql) { Copy-ToPackage $temp $c (Join-Path $Destino '_sql') }

    $arquivos = [ordered]@{}
    $doCommit = @(Invoke-Git -c core.quotepath=off ls-tree -r --name-only $shaAte) | Where-Object { $_ -match $PadraoSite } | Sort-Object
    foreach ($c in $doCommit) {
        $arquivos[$c] = Get-DeployHash (Join-Path $temp ($c -replace '/', '\'))
    }

    $manifesto = [ordered]@{
        commit       = $shaAte
        subject      = (Invoke-Git log -1 --format=%s $shaAte) -join ' '
        committed_at = (Invoke-Git log -1 --format=%cI $shaAte) -join ''
        generated_at = (Get-Date).ToString('o')
        files        = $arquivos
    }
    # Sem BOM: o json_decode do PHP recusa o arquivo com BOM.
    Write-Utf8 (Join-Path $Destino 'deploy-manifest.json') ($manifesto | ConvertTo-Json -Depth 3) $false
}
finally {
    & git worktree remove --force $temp | Out-Null
}

# ── LEIA-ME ───────────────────────────────────────────────────────────────
function Format-Lista($Itens, [string]$Vazio) {
    if ($Itens.Count -eq 0) { return "    ($Vazio)" }
    return ($Itens | ForEach-Object { "    $_" }) -join "`r`n"
}

$assunto = $manifesto.subject
$hoje = Get-Date -Format 'yyyy-MM-dd'
$l = New-Object System.Collections.Generic.List[string]
$l.Add("DEPLOY — Empreende Vitória")
$l.Add("Versão:   $ateCurto — $assunto")
$l.Add("Desde:    $deCurto ($Desde)  →  até: $ateCurto ($Ate)")
$l.Add("Gerado:   $(Get-Date -Format 'dd/MM/yyyy HH:mm')")
$l.Add("Servidor: /home/prefeituradavito/laravel/")
$l.Add("")
foreach ($a in $avisos) { $l.Add("!! ATENÇÃO: $a"); $l.Add("") }

$l.Add("PASSO 1 — SQL no phpMyAdmin, ANTES dos arquivos (estão em _sql\, não sobem):")
$l.Add((Format-Lista $sql 'nenhum'))
$l.Add("    Leia o cabeçalho de cada script: ele diz o que conferir antes e depois.")
$l.Add("")
$l.Add("PASSO 2 — Subir os arquivos ($($subir.Count)) para /laravel/, sobrescrevendo:")
$l.Add("    Arraste as pastas desta pasta. NÃO arraste: LEIA-ME.txt, _sql, deploy-manifest.json.")
$l.Add((Format-Lista $subir 'nenhum'))
if (@($subir | Where-Object { $_ -match '^public/assets/' }).Count -gt 0) {
    $l.Add("    !! public/assets mudou: copie esses arquivos TAMBÉM para /www/empreendevitoria/assets/.")
}
if (@($subir | Where-Object { $_ -match '^composer\.' }).Count -gt 0) {
    $l.Add("    !! composer.json/lock mudou: a pasta vendor/ do servidor precisa ser atualizada.")
}
$l.Add("")
$l.Add("PASSO 3 — APAGAR no servidor ($($apagar.Count)) — foram removidos no git:")
$l.Add((Format-Lista $apagar 'nenhum'))
$l.Add("")
$l.Add("PASSO 4 — Subir deploy-manifest.json para /laravel/ (por último).")
$l.Add("")
$l.Add("PASSO 5 — No backoffice, Sistema → Versão:")
$l.Add("    • tem que aparecer 'Servidor atualizado' com a versão $ateCurto;")
$l.Add("    • clique em 'Limpar cache'.")
$l.Add("    Se algum arquivo aparecer em vermelho, suba-o de novo DESTA pasta.")
$l.Add("")
$l.Add("PASSO 6 — Testar o que mudou nesta versão.")
$l.Add("")
$l.Add("PASSO 7 — Só com tudo verde e testado, marcar a versão no projeto:")
$l.Add("    git tag -f producao $ateCurto")
$l.Add("    git tag -f producao-$hoje $ateCurto")
$l.Add("")
$l.Add("Não sobem (não são usados pelo site no servidor):")
$l.Add((Format-Lista $ignorados 'nenhum'))

Write-Utf8 (Join-Path $Destino 'LEIA-ME.txt') ($l -join "`r`n") $true

# ── Resumo no terminal ────────────────────────────────────────────────────
Write-Host ""
Write-Host "Pasta de deploy: $Destino" -ForegroundColor Green
Write-Host ("  {0} arquivo(s) para subir, {1} para apagar, {2} SQL, {3} arquivo(s) no manifesto" -f $subir.Count, $apagar.Count, $sql.Count, $arquivos.Count)
foreach ($a in $avisos) { Write-Host "  ATENÇÃO: $a" -ForegroundColor Yellow }
Write-Host "  Siga o LEIA-ME.txt."
