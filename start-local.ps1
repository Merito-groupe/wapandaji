# Demarre le site Wapandaji en local avec SQLite (serveur PHP integre).
# Usage : .\start-local.ps1            (port 8080 par defaut)
#         .\start-local.ps1 -Port 8081
param(
    [int]$Port = 8080
)

$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $MyInvocation.MyCommand.Path
$ini  = Join-Path $root 'php-local.ini'

# 1. Localiser php.exe
$php = $null
if (Test-Path 'C:\php\php.exe') {
    $php = 'C:\php\php.exe'
} else {
    $cmd = Get-Command php.exe -ErrorAction SilentlyContinue
    if ($cmd) { $php = $cmd.Source }
}
if (-not $php) {
    Write-Host "PHP introuvable. Installez PHP ou placez php.exe dans C:\php." -ForegroundColor Red
    exit 1
}

# 2. Verifier que le port est libre
$busy = Test-NetConnection -ComputerName 'localhost' -Port $Port -InformationLevel Quiet -WarningAction SilentlyContinue
if ($busy) {
    Write-Host "Le port $Port est deja utilise. Arretez le serveur qui l'occupe (Ctrl+C dans son terminal) ou relancez avec -Port 8081." -ForegroundColor Yellow
    exit 1
}

# 3. Creer la base SQLite si besoin
$dbPath = Join-Path $root 'storage\wapandaji.sqlite'
$env:WAPANDAJI_DB_DRIVER = 'sqlite'
$env:WAPANDAJI_SQLITE_PATH = $dbPath
if (-not (Test-Path $dbPath)) {
    Write-Host "Creation de la base de donnees locale..." -ForegroundColor Cyan
    & $php -c $ini (Join-Path $root 'dev\init-db.php')
    if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
}

# 4. Lancer le serveur avec le routeur (gere les URL propres)
Set-Location $root
Write-Host "Serveur local : http://localhost:$Port" -ForegroundColor Green
Write-Host "Admin         : http://localhost:$Port/connexion  (ADMIN / admin123)" -ForegroundColor Green
Write-Host "Ctrl+C pour arreter." -ForegroundColor DarkGray
& $php -c $ini -S "localhost:$Port" -t $root (Join-Path $root 'router.php')
