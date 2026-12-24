# Aktifkan runtime hanya untuk terminal PowerShell ini dan proses turunannya.
$projectPhp = Join-Path $PSScriptRoot '..\.tools\php85' -Resolve
if (!(Test-Path -LiteralPath "$projectPhp\php.exe")) {
    throw 'PHP 8.5 proyek belum terpasang. Lihat README.md.'
}
if (($env:Path -split ';')[0] -ne $projectPhp) {
    $env:Path = "$projectPhp;$env:Path"
}
php -r "exit(PHP_MAJOR_VERSION === 8 && PHP_MINOR_VERSION === 5 ? 0 : 1);"
if ($LASTEXITCODE -ne 0) { throw 'Terminal ini tidak menggunakan PHP 8.5.' }
