#!/bin/sh
set -a
source .env
set +a

echo "connessione al database MySQL..."
#echo "inserire password di default: $MYSQL_ROOT_PASSWORD"
#docker compose exec db mysql -u root -p 

echo "inserire password di studente: $MYSQL_PASSWORD"
docker compose exec db mysql -u studente -p 
