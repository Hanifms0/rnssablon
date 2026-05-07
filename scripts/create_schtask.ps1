<#
create_schtask.ps1
Creates a Windows Scheduled Task that runs sync_payments.ps1 daily
Usage:
  .\create_schtask.ps1 -ProjectPath 'C:\xampp\htdocs\final_resi' -Time '02:00' -TaskName 'FinalResi-SyncPayment'
#>
param(
    [string]$ProjectPath = 'C:\xampp\htdocs\final_resi',
    [string]$Time = '02:00',
    [string]$TaskName = 'FinalResi-SyncPayment'
)

$scriptPath = Join-Path $ProjectPath 'scripts\sync_payments.ps1'
if (-not (Test-Path $scriptPath)) { Write-Error "Script not found: $scriptPath"; exit 1 }

$pwshPath = Join-Path $env:windir 'System32\WindowsPowerShell\v1.0\powershell.exe'
$action = "\"$pwshPath\" -NoProfile -ExecutionPolicy Bypass -File \"$scriptPath\""

Write-Output "Creating scheduled task '$TaskName' to run daily at $Time"
$schtasks = "schtasks /Create /SC DAILY /TN $TaskName /TR $action /ST $Time /F"
Invoke-Expression $schtasks
Write-Output "Scheduled task created (or updated)."