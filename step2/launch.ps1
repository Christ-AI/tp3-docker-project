Write-Host "=== Étape 2 - HTTP + SCRIPT(mysqli) + DATA ==="

docker stop http script data 2>$null
docker rm   http script data 2>$null

docker network create tp3-net 2>$null

docker run -d --name data --network tp3-net -v "${PWD}\db:/docker-entrypoint-initdb.d" -e MARIADB_RANDOM_ROOT_PASSWORD=yes -e MARIADB_DATABASE=testdb -e MARIADB_USER=tpuser -e MARIADB_PASSWORD=tpPass123 mariadb:latest

docker build -t php-mysqli .

docker run -d --name script --network tp3-net -v "${PWD}\src:/app" php-mysqli

docker run -d --name http --network tp3-net -p 8080:80 -v "${PWD}\src:/app" -v "${PWD}\config\default.conf:/etc/nginx/conf.d/default.conf" nginx

Write-Host "=== Étape 2 lancée → http://localhost:8080 et /test.php ==="
