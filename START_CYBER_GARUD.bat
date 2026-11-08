@echo off
title Cyber Garud Samhita - Starting Ecosystem...
color 0b
echo ===============================================================================
echo               CYBER GARUD SAMHITA (साइबर गरुड़ संहिता)
echo             Knowledge. Intelligence. Protection. (Version 4.1)
echo ===============================================================================
echo.
echo [1/3] Initializing SQLite Relational Database & Seed Data...
"D:\xampp\php\php.exe" -r "require_once 'database/Database.php'; \App\Database\Database::getConnection();"

echo [2/3] Starting ThreatTrace v4 Engine on port 8001...
start "ThreatTrace Engine [Port 8001]" "C:\Users\hp\AppData\Local\Programs\Python\Python312\python.exe" -m uvicorn main:app --app-dir threattrace-service/app --port 8001

echo [3/3] Starting Cyber Garud Samhita PHP Web Portal on port 8765...
start "Cyber Garud Samhita Portal [Port 8765]" "D:\xampp\php\php.exe" -S 127.0.0.1:8765 -t public

echo.
echo ===============================================================================
echo  Ecosystem is running!
echo  - Portal URL: http://127.0.0.1:8765
echo  - ThreatTrace Engine & Visual Lab: http://127.0.0.1:8001
echo.
echo  Demo Credentials:
echo  * Administrator : admin@cybergarud.gov.in / Admin@CyberGarud2026!
echo  * Analyst       : analyst@cybergarud.gov.in / Analyst@CyberGarud2026!
echo  * Citizen User  : citizen@example.com / User@CyberGarud2026!
echo ===============================================================================
echo.
timeout /t 3 /nobreak >nul
start http://127.0.0.1:8765
pause
