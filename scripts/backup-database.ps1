param(
    [string]$Database = "lavigne",
    [string]$User = "root",
    [string]$Password = "",
    [string]$HostName = "127.0.0.1",
    [int]$Port = 3306,
    [string]$Output = "database\backups\latest.sql"
)

$projectRoot = Split-Path -Parent $PSScriptRoot
$outputPath = Join-Path $projectRoot $Output
$outputDirectory = Split-Path -Parent $outputPath

if (-not (Get-Command mysqldump -ErrorAction SilentlyContinue)) {
    Write-Error "mysqldump est introuvable. Ajoute MariaDB/MySQL au PATH."
    exit 1
}

New-Item -ItemType Directory -Force -Path $outputDirectory | Out-Null

$arguments = @(
    "--host=$HostName",
    "--port=$Port",
    "--user=$User",
    "--databases",
    $Database,
    "--single-transaction",
    "--routines",
    "--triggers",
    "--result-file=$outputPath"
)

if ($Password -ne "") {
    $arguments = @("--password=$Password") + $arguments
}

& mysqldump @arguments

if ($LASTEXITCODE -ne 0) {
    Write-Error "La sauvegarde de la base a échoué."
    exit $LASTEXITCODE
}

Write-Host "Sauvegarde créée : $outputPath"
Write-Host "Attention : ce fichier est ignoré par Git. Copie-le par un moyen privé si tu veux restaurer cette base ailleurs."
