param(
    [Parameter(Mandatory = $true)]
    [string]$KeyPath,
    [string]$ServerIp = "3.25.238.126",
    [string]$SshUser = "ubuntu",
    [string]$RemoteDir = "~/Paws"
)

$ErrorActionPreference = "Stop"

if (-not (Test-Path -LiteralPath $KeyPath)) {
    Write-Error "Key file not found: $KeyPath"
    exit 1
}

$dumpFile = Join-Path $env:TEMP "petshop_db_sync.sql"

Write-Host "[1/2] Pulling petshop_db from AWS ($ServerIp)..." -ForegroundColor Cyan
$sqlLines = ssh -o BatchMode=yes -i $KeyPath "$SshUser@$ServerIp" "cd $RemoteDir && sudo docker compose -f docker-compose.prod.yml exec -T db mysqldump --default-character-set=utf8mb4 --single-transaction -uroot -p123456 petshop_db"
[System.IO.File]::WriteAllText($dumpFile, ($sqlLines -join "`n"), (New-Object System.Text.UTF8Encoding $false))

Write-Host "[2/2] Importing into local MySQL (pho_cafe-db-1)..." -ForegroundColor Cyan
docker cp $dumpFile pho_cafe-db-1:/tmp/petshop_db_sync.sql
docker exec pho_cafe-db-1 sh -c "mysql --default-character-set=utf8mb4 -uroot -p123456 petshop_db < /tmp/petshop_db_sync.sql && rm /tmp/petshop_db_sync.sql"
Remove-Item -LiteralPath $dumpFile -Force -ErrorAction SilentlyContinue

Write-Host "Done! Open http://127.0.0.1 to inspect the synced database." -ForegroundColor Green
