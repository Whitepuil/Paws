param(
    [string]$KeyPath = (Join-Path $PSScriptRoot "paws.pem"),
    [string]$ServerIp = "3.25.238.126",
    [string]$SshUser = "ubuntu",
    [string]$RemoteDir = "~/Paws",
    [string]$LocalDbContainer = "paws-db-1"
)

$ErrorActionPreference = "Stop"

if (-not (Test-Path -LiteralPath $KeyPath)) {
    Write-Error "Key file not found: $KeyPath"
    exit 1
}

$dumpFile = Join-Path $env:TEMP "petshop_db_sync.sql"
$remoteTmp = "/tmp/petshop_db_sync.sql"
$sshOpts = @("-o", "BatchMode=yes", "-o", "ConnectTimeout=10", "-o", "ServerAliveInterval=5")

Write-Host "[1/3] Dumping petshop_db on AWS ($ServerIp)..." -ForegroundColor Cyan
ssh @sshOpts -i $KeyPath "$SshUser@$ServerIp" "cd $RemoteDir && sudo docker compose -f docker-compose.prod.yml exec -T db mysqldump --default-character-set=utf8mb4 --single-transaction -uroot -p123456 petshop_db > $remoteTmp"

Write-Host "[2/3] Downloading binary UTF-8 dump via SCP..." -ForegroundColor Cyan
scp @sshOpts -i $KeyPath "$SshUser@${ServerIp}:$remoteTmp" $dumpFile

Write-Host "[3/3] Importing into local MySQL ($LocalDbContainer)..." -ForegroundColor Cyan
docker cp $dumpFile "${LocalDbContainer}:/tmp/petshop_db_sync.sql"
docker exec $LocalDbContainer sh -c "mysql --default-character-set=utf8mb4 -uroot -p123456 petshop_db < /tmp/petshop_db_sync.sql && rm -f /tmp/petshop_db_sync.sql"
Remove-Item -LiteralPath $dumpFile -Force -ErrorAction SilentlyContinue
ssh @sshOpts -i $KeyPath "$SshUser@$ServerIp" "rm -f $remoteTmp" 2>$null | Out-Null

Write-Host "Done! Open http://127.0.0.1 to inspect the synced database." -ForegroundColor Green
