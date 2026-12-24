param(
    [string]$MySqlHome = 'C:\laragon\bin\mysql\mysql-8.4.3-winx64',
    [switch]$FirstStart
)

$ErrorActionPreference = 'Stop'
$tools = Join-Path $PSScriptRoot '..\.tools' -Resolve
$server = Join-Path $MySqlHome 'bin\mysqld.exe' -Resolve
$data = Join-Path $tools 'mysql'
$pidFile = Join-Path $tools 'mysql.pid'
if (!(Test-Path "$data\mysql.ibd")) { throw 'Data MySQL belum siap. Lihat README.md.' }

function Test-ProjectMySql {
    if (!(Test-Path $pidFile)) { return $false }
    $serverId = [int](Get-Content $pidFile -Raw)
    $process = Get-Process -Id $serverId -ErrorAction SilentlyContinue
    if (!$process -or $process.Path -ne $server) { return $false }
    $listener = Get-NetTCPConnection -LocalPort 3307 -State Listen -ErrorAction SilentlyContinue
    return ($listener.OwningProcess -eq $serverId -and $listener.LocalAddress -eq '127.0.0.1')
}

if (Test-ProjectMySql) {
    Write-Output 'MySQL VBATVERSE sudah aktif di 127.0.0.1:3307.'
    return
}
if ([Net.NetworkInformation.IPGlobalProperties]::GetIPGlobalProperties().GetActiveTcpListeners().Port -contains 3307) {
    throw 'Port 3307 sedang dipakai proses lain.'
}

$arguments = @(
    '--no-defaults', "--basedir=""$MySqlHome""", "--datadir=""$data""",
    "--pid-file=""$pidFile""", "--log-error=""$tools\mysql.log""",
    '--bind-address=127.0.0.1', '--port=3307', '--mysqlx=OFF',
    '--innodb-buffer-pool-size=128M', '--max-connections=25', '--skip-log-bin'
)
if ($FirstStart) { $arguments += "--init-file=""$tools\first-start.sql""" }
$instance = Start-Process -FilePath $server -ArgumentList $arguments -WindowStyle Hidden -PassThru
for ($i = 0; $i -lt 45; $i++) {
    Start-Sleep -Seconds 1
    if ($instance.HasExited) { break }
    if (Test-ProjectMySql) {
        Write-Output 'MySQL VBATVERSE aktif di 127.0.0.1:3307.'
        return
    }
}
throw 'MySQL belum siap. Periksa .tools\mysql.log.'
