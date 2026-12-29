# Demarre la version React (Vite) en local.
# Usage : .\start-react.ps1
$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location $root

$npm = 'npm.cmd'
if (-not (Get-Command $npm -ErrorAction SilentlyContinue)) {
    Write-Host "npm est introuvable. Installez Node.js (https://nodejs.org)." -ForegroundColor Red
    exit 1
}

if (-not (Test-Path (Join-Path $root 'node_modules'))) {
    Write-Host "Installation des dependances..." -ForegroundColor Cyan
    & $npm install --no-audit --no-fund
    if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
}

Write-Host "Version React : http://localhost:5173" -ForegroundColor Green
Write-Host "Admin         : http://localhost:5173/connexion  (ADMIN / admin123)" -ForegroundColor Green
Write-Host "Ctrl+C pour arreter." -ForegroundColor DarkGray
& $npm run dev -- --open
