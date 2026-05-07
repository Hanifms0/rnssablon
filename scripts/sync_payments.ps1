<#
sync_payments.ps1
Usage: Run from project root (or provide -ProjectPath)
  .\sync_payments.ps1 [-PhpPath 'C:\xampp\php\php.exe'] [-ProjectPath 'C:\xampp\htdocs\final_resi']

What it does:
- Finds php.exe (or uses provided path)
- Runs migration: Dev_migration::run (safe to run repeatedly)
- Runs Laporan::sinkronisasi_pembayaran
- Logs output to scripts\logs\sync_YYYYMMDD.log
#>
param(
    [string]$PhpPath = '',
    [string]$ProjectPath = ''
)

# resolve project path
if (-not $ProjectPath) {
    $ProjectPath = Split-Path -Parent $MyInvocation.MyCommand.Definition
}

# ensure logs dir
$logDir = Join-Path $ProjectPath 'scripts\logs'
if (!(Test-Path $logDir)) { New-Item -ItemType Directory -Path $logDir | Out-Null }
$logFile = Join-Path $logDir "sync_$(Get-Date -Format 'yyyyMMdd').log"

# find php.exe
if (-not $PhpPath) {
    $phpCmd = Get-Command php.exe -ErrorAction SilentlyContinue
    if ($phpCmd) { $PhpPath = $phpCmd.Path }
}

$possibles = @($PhpPath, 'C:\xampp\php\php.exe', 'C:\Program Files\PHP\php.exe', 'C:\Program Files (x86)\PHP\php.exe') | Where-Object { $_ -and (Test-Path $_) }
if ($possibles.Count -gt 0) { $PhpPath = $possibles[0] }

if (-not (Test-Path $PhpPath)) {
    Write-Error "php.exe not found. Provide -PhpPath parameter, or add php.exe to PATH. Example: .\sync_payments.ps1 -PhpPath 'C:\\xampp\\php\\php.exe'"
    exit 1
}

Push-Location $ProjectPath

function RunAndLog([string[]] $argsList) {
    $ts = Get-Date -Format 'yyyy-MM-dd HH:mm:ss'
    $procInfo = & $PhpPath @argsList 2>&1
    $entry = "[$ts] php $($argsList -join ' ')`n$procInfo`n"
    Add-Content -Path $logFile -Value $entry
    Write-Output $entry
}

# Run migration (safe, idempotent)
RunAndLog @('index.php','Dev_migration','run')

# Run synchronization
RunAndLog @('index.php','Laporan','sinkronisasi_pembayaran')

Pop-Location

Write-Output "Done. Log: $logFile"