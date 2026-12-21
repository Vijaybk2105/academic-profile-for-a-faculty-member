# Launches the Academic Faculty Profile Website with PDO SQLite and router.php enabled.
$ErrorActionPreference = "Stop"

$phpCmd = Get-Command php -ErrorAction Stop
$phpDir = Split-Path -Parent $phpCmd.Source
$extDir = Join-Path $phpDir "ext"

if (Test-Path (Join-Path $extDir "php_pdo_sqlite.dll")) {
    $phpArgs = @("-d", "extension_dir=$extDir", "-d", "extension=pdo_sqlite")
} else {
    $phpArgs = @()
}

Write-Host "Initializing SQLite database..." -ForegroundColor Cyan
& $phpCmd.Source @phpArgs "database/init.php"

Write-Host "Starting server at http://localhost:8000 (Ctrl+C to stop)..." -ForegroundColor Green
& $phpCmd.Source @phpArgs "-S" "localhost:8000" "router.php"
