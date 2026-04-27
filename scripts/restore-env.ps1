param(
    [switch]$Force
)

$projectRoot = Split-Path -Parent $PSScriptRoot
$envPath = Join-Path $projectRoot '.env'
$examplePath = Join-Path $projectRoot '.env.example'

if (-not (Test-Path $examplePath)) {
    Write-Error ".env.example introuvable."
    exit 1
}

if ((Test-Path $envPath) -and -not $Force) {
    Write-Host ".env existe déjà. Utilise -Force pour le remplacer."
    exit 0
}

Copy-Item -LiteralPath $examplePath -Destination $envPath -Force
Write-Host ".env recréé depuis .env.example."
Write-Host "Lance ensuite : php artisan key:generate"
