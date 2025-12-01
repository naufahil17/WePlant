# PowerShell script to start FastAPI
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  STARTING FASTAPI (ML DETECTION API)" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$scriptPath = Split-Path -Parent $MyInvocation.MyCommand.Path
$datasetPath = Join-Path $scriptPath "Dataset"

Set-Location $datasetPath

Write-Host "Checking Python installation..." -ForegroundColor Yellow
$pythonVersion = python --version 2>&1
if ($LASTEXITCODE -ne 0) {
    Write-Host "ERROR: Python tidak ditemukan!" -ForegroundColor Red
    Write-Host "Silakan install Python terlebih dahulu." -ForegroundColor Red
    Read-Host "Press Enter to exit"
    exit 1
}

Write-Host $pythonVersion -ForegroundColor Green
Write-Host ""

Write-Host "Installing/Checking dependencies..." -ForegroundColor Yellow
pip install -r requirements.txt

Write-Host ""
Write-Host "Starting FastAPI server..." -ForegroundColor Yellow
Write-Host "URL: http://127.0.0.1:8000" -ForegroundColor Green
Write-Host ""
Write-Host "Press CTRL+C to stop the server" -ForegroundColor Yellow
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

python api.py

Read-Host "Press Enter to exit"


