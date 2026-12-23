# Tests unitaires pour Easy API Core

Ce dossier contient tous les tests unitaires PHPUnit pour le bundle.

## Structure

- `DependencyInjection/` - Tests pour la configuration et l'extension du bundle
- `Framework/Util/` - Tests pour les classes utilitaires
- `Framework/Model/` - Tests pour les classes de modèle (EntityConfiguration, EntityField)
- `bootstrap.php` - Bootstrap pour PHPUnit

## Exécution des tests

### Avec Docker (recommandé)

1. Démarrer le conteneur:
   ```bash
   docker compose up -d
   ```

2. Exécuter les tests:
   ```bash
   docker compose exec app ./vendor/bin/phpunit --configuration phpunit.xml.dist
   ```

   Ou utiliser le script:
   ```bash
   ./tests/run-tests.sh
   ```

### Avec Composer

```bash
# Installation des dépendances
composer install

# Exécuter les tests
composer test

# Avec couverture de code
composer test:coverage
composer test:coverage-html
```

### Commandes PHPUnit directes

```bash
# Tous les tests
php vendor/bin/phpunit --configuration phpunit.xml.dist

# Avec couverture texte
php vendor/bin/phpunit --configuration phpunit.xml.dist --coverage-text

# Avec couverture HTML
php vendor/bin/phpunit --configuration phpunit.xml.dist --coverage-html coverage

# Filtrer par groupe
php vendor/bin/phpunit --configuration phpunit.xml.dist --filter "ApiProblem"

# Un seul fichier de test
php vendor/bin/phpunit --configuration phpunit.xml.dist tests/Framework/Util/ApiProblemTest.php
```

## Ajouter un nouveau test

1. Créer un fichier de test dans le dossier approprié (ex: `tests/Framework/Util/NouvelleClasseTest.php`)
2. Étendre `PHPUnit\Framework\TestCase`
3. Ajouter des méthodes de test public qui commencent par `test`

## Bonnes pratiques

- Chaque classe doit avoir son propre fichier de test
- Les méthodes de test doivent être courtes et se concentrer sur un seul cas
- Utiliser des noms descriptifs pour les méthodes de test
- Éviter les dépendances externes dans les tests unitaires (utiliser des mocks si nécessaire)
- Les tests doivent être répétables et indépendants

## Classes actuellement testées

- `EasyApiCore\Util\ApiProblem` - Tests complets
- `EasyApiCore\Util\String\CaseConverter` - Tests complets
- `EasyApiCore\Util\String\Inflector` - Tests complets
- `EasyApiCore\Model\EntityConfiguration` - Tests complets
- `EasyApiCore\Model\EntityField` - Tests partiels
- `EasyApiCore\DependencyInjection\Configuration` - Tests basiques
- `EasyApiCore\DependencyInjection\EasyApiCoreExtension` - Tests basiques
