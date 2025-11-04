Write-Host "=== Étape 1 - HTTP (nginx) + SCRIPT (php-fpm) ==="

docker stop http script 2>$null
docker rm http script 2>$null

docker network create tp3-net 2>$null

docker run -d --name script --network tp3-net -v "${PWD}\src:/app" php:8.2-fpm

docker run -d --name http --network tp3-net -p 8080:80 -v "${PWD}\src:/app" -v "${PWD}\config\default.conf:/etc/nginx/conf.d/default.conf" nginx

Write-Host "=== Étape 1 lancée → http://localhost:8080 ==="
