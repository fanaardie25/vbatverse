param(
    [string]$MySqlHome = 'C:\laragon\bin\mysql\mysql-8.4.3-winx64'
)

$ErrorActionPreference = 'Stop'
$root = Split-Path $PSScriptRoot
$tools = Join-Path $root '.tools' -Resolve
$server = Join-Path $MySqlHome 'bin\mysqld.exe' -Resolve
$data = Join-Path $tools 'mysql'
$sql = Join-Path $tools 'first-start.sql'
$rootConfig = Join-Path $tools 'mysql-admin.ini'
$client = Join-Path $MySqlHome 'bin\mysql.exe' -Resolve
foreach ($target in $data,$sql,$rootConfig,"$root\.env","$root\.env.testing") {
    if (Test-Path -LiteralPath $target) { throw "Target sudah ada. Setup dibatalkan untuk melindungi $target" }
}
if ([Net.NetworkInformation.IPGlobalProperties]::GetIPGlobalProperties().GetActiveTcpListeners().Port -contains 3307) {
    throw 'Port 3307 sedang dipakai.'
}
function New-LocalSecret {
    $bytes = New-Object byte[] 32
    $rng = [Security.Cryptography.RandomNumberGenerator]::Create()
    try { $rng.GetBytes($bytes) } finally { $rng.Dispose() }
    return [Convert]::ToBase64String($bytes)
}
$admin = New-LocalSecret
$local = New-LocalSecret
$testing = New-LocalSecret
& $server --no-defaults --initialize "--basedir=$MySqlHome" "--datadir=$data" "--log-error=$tools\mysql-init.log"
if ($LASTEXITCODE) { throw 'Inisialisasi gagal. Periksa .tools\mysql-init.log secara lokal.' }

@"
[client]
host=127.0.0.1
port=3307
user=root
password=$admin
"@ | Out-File -LiteralPath $rootConfig -Encoding ascii -NoClobber

@"
ALTER USER 'root'@'localhost' IDENTIFIED BY '$admin';
CREATE DATABASE vbatverse_local CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE vbatverse_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'vbatverse_app'@'127.0.0.1' IDENTIFIED BY '$local';
CREATE USER 'vbatverse_test'@'127.0.0.1' IDENTIFIED BY '$testing';
GRANT ALL PRIVILEGES ON ``vbatverse\_local``.* TO 'vbatverse_app'@'127.0.0.1';
GRANT ALL PRIVILEGES ON ``vbatverse\_testing``.* TO 'vbatverse_test'@'127.0.0.1';
"@ | Out-File -LiteralPath $sql -Encoding ascii -NoClobber

$envTemplate = Get-Content -Raw -LiteralPath "$root\.env.example"
$envTemplate.Replace('APP_KEY=',"APP_KEY=base64:$(New-LocalSecret)").Replace('DB_PASSWORD=',"DB_PASSWORD=$local").TrimEnd() |
    Out-File -LiteralPath "$root\.env" -Encoding ascii -NoClobber
$envTemplate.Replace('APP_ENV=local','APP_ENV=testing').Replace('APP_KEY=',"APP_KEY=base64:$(New-LocalSecret)").Replace('DB_PASSWORD=',"DB_PASSWORD=$testing").Replace('vbatverse_local','vbatverse_testing').Replace('vbatverse_app','vbatverse_test').TrimEnd() |
    Out-File -LiteralPath "$root\.env.testing" -Encoding ascii -NoClobber

try {
    & "$PSScriptRoot\start-mysql.ps1" -MySqlHome $MySqlHome -FirstStart
    & $client "--defaults-file=$rootConfig" --execute="SELECT @@port, @@datadir; SHOW DATABASES;"
    if ($LASTEXITCODE) { throw 'Verifikasi server gagal.' }
} finally {
    Remove-Item -LiteralPath $sql
}
