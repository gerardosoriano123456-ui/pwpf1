$ErrorActionPreference = 'Stop'

$baseDirectory = Join-Path $env:ProgramFiles 'MySQL\MySQL Server 8.4'
$server = Join-Path $baseDirectory 'bin\mysqld.exe'
$dataDirectory = Join-Path $env:LOCALAPPDATA 'BookManager\mysql-data'

if (-not (Test-Path -LiteralPath $server)) {
    throw "MySQL Server was not found at $server."
}

if (-not (Test-Path -LiteralPath $dataDirectory)) {
    throw "MySQL data directory was not found at $dataDirectory."
}

& $server "--basedir=$baseDirectory" "--datadir=$dataDirectory" --bind-address=127.0.0.1 --port=3306 --console
