Write-Host "=== Étape 0 - Nettoyage Docker ==="

# Stop containers if any
docker ps -q | ForEach-Object { docker stop $_ } 2>$null

# Remove containers if any
docker ps -aq | ForEach-Object { docker rm $_ } 2>$null

#  Purges supplémentaires :
docker images -q | ForEach-Object { docker rmi $_ } 2>$null
docker network prune -f

Write-Host "=== OK - Environnement propre ==="
