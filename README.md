# TP Docker #3 — Infrastructure Web Multi-Conteneurs

Auteur : Christ Oguiamah  
Établissement : Aivancity - Programme Grande École (PGE3FR)  
Année : 2025  
Technologies : Docker, Nginx, PHP-FPM, MariaDB, PowerShell, Docker Compose  

## Objectif du projet
Ce TP consiste à construire une architecture web complète (Nginx + PHP-FPM + MariaDB) avec Docker.  
Chaque étape illustre la montée en complexité : conteneurs isolés, communication réseau, puis orchestration via Docker Compose.

## Structure du projet
tp3-docker-project/

├─ step0/  → Initialisation et nettoyage

│  └─ launch.ps1
├─ step1/  → HTTP + PHP-FPM (phpinfo)

│  ├─ config/default.conf

│  ├─ src/index.php

│  └─ launch.ps1

├─ step2/  → Ajout de MariaDB + test CRUD

│  ├─ config/default.conf

│  ├─ src/index.php

│  ├─ src/test.php

│  ├─ db/create.sql

│  ├─ Dockerfile

│  └─ launch.ps1

└─ step3/  → Version finale avec Docker Compose

   ├─ config/default.conf
   
   ├─ src/index.php
   
   ├─ src/test.php
   
   ├─ db/create.sql
   
   ├─ Dockerfile
   
   ├─ docker-compose.yml
   
   └─ launch.ps1

## Étape 0 — Initialisation
- Nettoyage des anciens conteneurs.
- Création du dossier principal et initialisation Git.
- Script PowerShell `launch.ps1` pour automatiser le setup.

## Étape 1 — Serveur HTTP + PHP-FPM
- Conteneur Nginx (port 8080).
- Conteneur PHP-FPM (FastCGI sur port 9000).
- Fichier index.php avec phpinfo() pour tester la configuration.
Commande :
    cd step1
    .\launch.ps1
Résultat : http://localhost:8080 → page phpinfo().

## Étape 2 — Ajout de MariaDB et test CRUD
- Conteneur MariaDB initialisé via db/create.sql.
- Dockerfile PHP avec installation de l’extension mysqli.
- Page test.php effectuant :
  * Incrémentation d’un compteur.
  * Insertion et affichage des utilisateurs.
Commandes :
    cd step2
    .\launch.ps1
Résultat :  
- http://localhost:8080 → “Étape 2 OK”  
- http://localhost:8080/test.php → compteur + liste utilisateurs.

## Étape 3 — Orchestration avec Docker Compose
- Réseau Docker tp3-net.
- 3 services : http (nginx), script (php-fpm), data (mariadb).
- Déploiement complet automatisé.
Commandes :
    cd step3
    docker compose up -d
Arrêt :
    docker compose down
Résultat :
- http://localhost:8080 → page d’accueil stylisée  
- http://localhost:8080/test.php → compteur CRUD fonctionnel.

## Résultat attendu
Page / → message de bienvenue + lien vers /test.php  
Page /test.php → compteur qui s’incrémente et nouveaux utilisateurs à chaque rafraîchissement.

## Schéma d’architecture
Client (navigateur)
 ↓
Nginx  (http, port 8080)
 ↓ FastCGI
PHP-FPM (script)
 ↓ TCP 3306
MariaDB (data)

## Technologies principales
Docker 26+, Nginx latest, PHP-FPM 8.2, MariaDB latest, PowerShell 7+, Docker Compose v2.

## Commandes utiles
docker ps → conteneurs actifs  
docker logs http → logs nginx  
docker exec -it http nginx -t → tester la conf  
docker exec -it script bash → shell PHP  
docker exec -it data mariadb -u tpuser -p → base  
docker rm -f $(docker ps -aq) → stop/clean

## Bonnes pratiques
- Séparation src/config/db.  
- Encodage UTF-8 sans BOM.  
- Réseau commun tp3-net.  
- Scripts PowerShell pour automatisation.  
- Versionnement Git complet.  
- Documentation claire (ce fichier).

## Auteur
Christ Oguiamah  
Étudiant en 3ᵉ année – Aivancity  
Passionné par la Data Science, l’IA et l’infrastructure logicielle.  
Projet réalisé dans le cadre du module Docker 2025.

## Licence
Projet pédagogique © 2025 — Christ Oguiamah (Aivancity).  
Toute réutilisation doit mentionner la source originale.
