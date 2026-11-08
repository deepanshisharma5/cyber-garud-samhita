# Cyber Garud Samhita (साइबर गरुड़ संहिता) - PowerShell Launcher
Write-Host "=================================================================" -ForegroundColor Cyan
Write-Host "         CYBER GARUD SAMHITA - Knowledge. Intelligence. Protection." -ForegroundColor White
Write-Host "=================================================================" -ForegroundColor Cyan

$projectRoot = $PSScriptRoot
Set-Location $projectRoot

# 1. Initialize DB
Write-Host "`n[1/3] Ensuring Database & Seeds are ready..." -ForegroundColor Yellow
& "D:\xampp\php\php.exe" -r "require_once 'database/Database.php'; \App\Database\Database::getConnection();"

# 2. Launch ThreatTrace Python Microservice
Write-Host "[2/3] Launching ThreatTrace v4 Engine on port 8001..." -ForegroundColor Yellow
$ttProc = Start-Process -FilePath "C:\Users\hp\AppData\Local\Programs\Python\Python312\python.exe" -ArgumentList "-m", "uvicorn", "main:app", "--app-dir", "$projectRoot\threattrace-service\app", "--port", "8001" -PassThru -WindowStyle Hidden

# 3. Launch PHP Built-In Server
Write-Host "[3/3] Launching Cyber Garud Samhita Portal on http://127.0.0.1:8765..." -ForegroundColor Yellow
$phpProc = Start-Process -FilePath "D:\xampp\php\php.exe" -ArgumentList "-S", "127.0.0.1:8765", "-t", "$projectRoot\public" -PassThru -WindowStyle Hidden

Start-Sleep -Seconds 2

Write-Host "`n=================================================================" -ForegroundColor Green
Write-Host " Services are Active!" -ForegroundColor White
Write-Host " Web Portal        : http://127.0.0.1:8765" -ForegroundColor Cyan
Write-Host " ThreatTrace Engine: http://127.0.0.1:8001" -ForegroundColor Cyan
Write-Host "`n Credentials:" -ForegroundColor White
Write-Host " Admin   : admin@cybergarud.gov.in / Admin@CyberGarud2026!" -ForegroundColor Gray
Write-Host " Citizen : citizen@example.com / User@CyberGarud2026!" -ForegroundColor Gray
Write-Host "=================================================================" -ForegroundColor Green
Write-Host "`nPress Ctrl+C or Enter to stop both servers..." -ForegroundColor DarkGray

Start-Process "http://127.0.0.1:8765"

try {
    Read-Host
} finally {
    Write-Host "Shutting down background services..." -ForegroundColor Yellow
    Stop-Process -Id $ttProc.Id -Force -ErrorAction SilentlyContinue
    Stop-Process -Id $phpProc.Id -Force -ErrorAction SilentlyContinue
    Write-Host "All services stopped cleanly." -ForegroundColor Green
}
