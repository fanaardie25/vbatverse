param(
    [string]$Laragon = 'C:\laragon',
    [string]$ApacheHome = 'C:\laragon\bin\apache\httpd-2.4.71-261112-Win64-VS18'
)

$ErrorActionPreference = 'Stop'
$root = (Split-Path $PSScriptRoot).Replace('\','/')
$homeDir = $ApacheHome.Replace('\','/')
$fcgid = (Join-Path $Laragon 'etc/apache2/modules/mod_fcgid.so' -Resolve).Replace('\','/')
$server = Join-Path $ApacheHome 'bin/httpd.exe' -Resolve
$cfg = "$root/.tools/apache.conf"
$pidFile = "$root/.tools/apache.pid"
$phpDir = "$root/.tools/php85"
if (!(Test-Path "$phpDir/php-cgi.exe")) { throw 'PHP CGI proyek tidak ditemukan.' }
if ([Net.NetworkInformation.IPGlobalProperties]::GetIPGlobalProperties().GetActiveTcpListeners().Port -contains 8085) {
    if (Test-Path $pidFile) {
        $process = Get-Process -Id ([int](Get-Content $pidFile -Raw)) -ErrorAction SilentlyContinue
        if ($process -and $process.Path -eq $server -and (Invoke-WebRequest -UseBasicParsing -Uri 'http://127.0.0.1:8085/up' -TimeoutSec 8).StatusCode -eq 200) {
            Write-Output 'Apache VBATVERSE sudah aktif di http://127.0.0.1:8085'
            return
        }
    }
    throw 'Port 8085 sudah digunakan.'
}

@"
ServerRoot "$homeDir"
ServerName 127.0.0.1:8085
Listen 127.0.0.1:8085
PidFile "$pidFile"
ErrorLog "$root/.tools/apache-error.log"
ThreadsPerChild 32
LoadModule authz_core_module modules/mod_authz_core.so
LoadModule authz_host_module modules/mod_authz_host.so
LoadModule dir_module modules/mod_dir.so
LoadModule mime_module modules/mod_mime.so
LoadModule rewrite_module modules/mod_rewrite.so
LoadModule fcgid_module "$fcgid"
TypesConfig conf/mime.types
FcgidInitialEnv PHPRC "$phpDir"
FcgidInitialEnv PATH "$phpDir;C:/Windows/System32;C:/Windows"
FcgidInitialEnv PHP_FCGI_MAX_REQUESTS 0
FcgidMaxRequestsPerProcess 0
FcgidMaxProcesses 3
FcgidMaxRequestLen 12582912
DocumentRoot "$root/public"
<Directory />
    Require all denied
    AllowOverride None
</Directory>
<Directory "$root/public">
    Options +FollowSymLinks +ExecCGI -Indexes
    AllowOverride FileInfo Options
    Require local
    DirectoryIndex index.php
    AddHandler fcgid-script .php
    FcgidWrapper "$phpDir/php-cgi.exe" .php
    <FilesMatch "^\.">
        Require all denied
    </FilesMatch>
</Directory>
"@ | Set-Content -LiteralPath $cfg -Encoding ascii

& $server -t -f $cfg
if ($LASTEXITCODE) { throw 'Konfigurasi Apache tidak valid.' }
$instance = Start-Process -FilePath $server -ArgumentList @('-f', """$cfg""") -PassThru -WindowStyle Hidden
for ($i=0; $i -lt 20; $i++) {
    Start-Sleep -Milliseconds 500
    if ($instance.HasExited) { break }
    try {
        if ((Invoke-WebRequest -UseBasicParsing -Uri 'http://127.0.0.1:8085/up' -TimeoutSec 5).StatusCode -eq 200) {
            Write-Output 'Apache VBATVERSE aktif di http://127.0.0.1:8085'
            return
        }
    } catch { if ($_.Exception.Response) { break } }
}
throw 'Apache belum siap. Periksa .tools/apache-error.log.'
