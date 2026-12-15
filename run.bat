@echo off
REM ---------------------------------------------------------------------------
REM  Wajbati - local development server
REM
REM  Usage:  run.bat            start on http://127.0.0.1:8000
REM          run.bat 8081       start on a different port
REM
REM  The script first stops stale dev servers (both the "artisan serve"
REM  wrapper and the PHP built-in server it spawns), because a leftover
REM  server keeps the old code alive and can answer on the port you expect.
REM  It also builds the Vite assets when they are missing (fresh clone).
REM ---------------------------------------------------------------------------
setlocal enabledelayedexpansion
cd /d "%~dp0"

set "PORT=%~1"
if "%PORT%"=="" set "PORT=8000"

set "PHP=C:\xampp\php\php.exe"
if not exist "%PHP%" (
    echo [ERROR] PHP not found at "%PHP%".
    echo         Add php.exe to your PATH or edit this file.
    exit /b 1
)

set "WAJBATI_ROOT=%~dp0"

REM ---------------------------------------------------------------------------
REM  Frontend assets live in public/build, which is git-ignored on purpose.
REM  A fresh clone therefore has no Vite manifest and every page answers with
REM  a 500 (ViteManifestNotFoundException), so build the assets once when the
REM  manifest is missing. Node.js must be installed for this step.
REM ---------------------------------------------------------------------------
if not exist "public\build\manifest.json" (
    echo [INFO]  Built frontend assets are missing - running "npm install && npm run build"...
    call npm install --no-audit --no-fund
    call npm run build
    if not exist "public\build\manifest.json" (
        echo [ERROR] Frontend assets are still missing.
        echo         Install Node.js, then run: npm install && npm run build
        exit /b 1
    )
)

echo [INFO]  Stopping stale dev servers...
powershell -NoProfile -ExecutionPolicy Bypass -Command ^
  "$root = $env:WAJBATI_ROOT;" ^
  "Get-CimInstance Win32_Process -Filter \"Name='php.exe'\" | ForEach-Object {" ^
  "  $cmd = $_.CommandLine;" ^
  "  if (-not $cmd) { return }" ^
  "  if ($cmd -match 'resources[\\/]server\.php') { if ($cmd -notlike ('*' + $root + '*')) { return } }" ^
  "  elseif ($cmd -notmatch 'artisan serve') { return }" ^
  "  Write-Output ('  stopping PID ' + $_.ProcessId);" ^
  "  Stop-Process -Id $_.ProcessId -Force -ErrorAction SilentlyContinue" ^
  "}"
timeout /t 2 /nobreak >nul

echo [INFO]  Clearing caches...
"%PHP%" artisan optimize:clear

echo [INFO]  Starting Wajbati on http://127.0.0.1:%PORT%
"%PHP%" artisan serve --host=127.0.0.1 --port=%PORT%

endlocal
