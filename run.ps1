# =====================================================================
#  run.ps1 — запуск фронтенда «Система управления библиотекой»
#
#  Что делает:
#   1) собирает ассеты (Tailwind + JS) через Vite, если они ещё не собраны;
#   2) запускает встроенный веб-сервер PHP так, чтобы он работал даже из
#      папки с кириллицей в пути (через короткий 8.3-путь и serve-router.php).
#
#  Запуск:  правый клик по файлу → "Запустить с помощью PowerShell"
#           или в терминале:  ./run.ps1
# =====================================================================

$ErrorActionPreference = 'Stop'
$proj = $PSScriptRoot

# Путь к PHP. Сначала ищем PHP в PATH, иначе берём портативный из профиля.
$php = (Get-Command php -ErrorAction SilentlyContinue).Source
if (-not $php) { $php = Join-Path $env:USERPROFILE 'php84\php.exe' }
if (-not (Test-Path $php)) {
    Write-Host "PHP не найден. Установите PHP 8.4 или поправьте путь в run.ps1" -ForegroundColor Red
    exit 1
}

# Короткие ASCII-пути (обход проблемы кириллицы во встроенном сервере PHP).
$fso = New-Object -ComObject Scripting.FileSystemObject
$projShort   = $fso.GetFolder($proj).ShortPath
$publicShort = $fso.GetFolder((Join-Path $proj 'public')).ShortPath
$router      = Join-Path $projShort 'serve-router.php'

# Сборка ассетов, если ещё нет манифеста (для разработки используйте: npm run dev).
if (-not (Test-Path (Join-Path $proj 'public\build\manifest.json'))) {
    Write-Host "Собираю ассеты (npm run build)..." -ForegroundColor Cyan
    npm run build
}

Write-Host ""
Write-Host "  Сервер запущен:  http://127.0.0.1:8000" -ForegroundColor Green
Write-Host "  Остановить:      Ctrl + C" -ForegroundColor DarkGray
Write-Host ""

& $php -S 127.0.0.1:8000 -t $publicShort $router
