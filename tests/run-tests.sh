#!/bin/bash

# Script pour exécuter les tests unitaires dans le conteneur Docker

echo "========================================="
echo "Lancement des tests unitaires PHPUnit"
echo "========================================="
echo ""

# Démarrer le conteneur en arrière-plan si ce n'est pas déjà fait
if ! docker compose ps | grep -q "easy-api-core-app"; then
    echo "Démarrage du conteneur..."
    docker compose up -d
    sleep 3
fi

# Installer les dépendances si nécessaire
echo "Installation des dépendances..."
docker compose exec -T app composer install --no-interaction 2>&1 | tail -5

echo ""
echo "Exécution des tests..."
docker compose exec -T app ./vendor/bin/phpunit --configuration phpunit.xml.dist "$@"
