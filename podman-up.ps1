$ErrorActionPreference = "Stop"
$root = Split-Path -Parent $MyInvocation.MyCommand.Path

podman network inspect agenda-net 2>$null | Out-Null
if ($LASTEXITCODE -ne 0) {
    podman network create agenda-net | Out-Null
}

podman rm -f agenda-php agenda-db 2>$null | Out-Null

podman build -t agenda-ws26 -f "$root\ws26\Containerfile" "$root\ws26"

podman run -d `
    --name agenda-db `
    --network agenda-net `
    -p 3306:3306 `
    -e MARIADB_ALLOW_EMPTY_ROOT_PASSWORD=yes `
    -v "$($root)\database:/docker-entrypoint-initdb.d:ro,Z" `
    docker.io/library/mariadb:10.11

Write-Host "Esperando a MariaDB..."
for ($i = 0; $i -lt 30; $i++) {
    podman exec agenda-db mariadb-admin ping -h 127.0.0.1 --silent 2>$null
    if ($LASTEXITCODE -eq 0) { break }
    Start-Sleep -Seconds 1
}

podman run -d `
    --name agenda-php `
    --network agenda-net `
    -p 80:80 `
    -e DB_HOST=agenda-db `
    -e DB_NAME=db_agenda `
    -e DB_USER=root `
    -e DB_PASS= `
    -v "$($root)\ws26:/var/www/html/ws26:Z" `
    localhost/agenda-ws26

Write-Host "Backend PHP listo en http://localhost/ws26/persona.php"
