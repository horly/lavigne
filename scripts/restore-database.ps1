param(
    [string]$Database = "lavigne",
    [string]$User = "root",
    [string]$Password = "",
    [string]$HostName = "127.0.0.1",
    [int]$Port = 3306,
    [string]$Input = "database\backups\latest.sql"
)

$projectRoot = Split-Path -Parent $PSScriptRoot
$inputPath = Join-Path $projectRoot $Input

if (-not (Test-Path $inputPath)) {
    Write-Error "Dump SQL introuvable : $inputPath"
    exit 1
}

if (-not (Get-Command mysql -ErrorAction SilentlyContinue)) {
    Write-Error "mysql est introuvable. Ajoute MariaDB/MySQL au PATH."
    exit 1
}

if ($Database -notmatch '^[A-Za-z0-9_]+$') {
    Write-Error "Nom de base invalide : $Database"
    exit 1
}

$createDatabaseSql = "CREATE DATABASE IF NOT EXISTS $Database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
$baseArguments = @(
    "--host=$HostName",
    "--port=$Port",
    "--user=$User"
)

if ($Password -ne "") {
    $baseArguments = @("--password=$Password") + $baseArguments
}

& mysql @baseArguments "--execute=$createDatabaseSql"

if ($LASTEXITCODE -ne 0) {
    Write-Error "La création de la base a échoué."
    exit $LASTEXITCODE
}

Get-Content -LiteralPath $inputPath | & mysql @baseArguments

if ($LASTEXITCODE -ne 0) {
    Write-Error "La restauration de la base a échoué."
    exit $LASTEXITCODE
}

Write-Host "Base restaurée depuis : $inputPath"
