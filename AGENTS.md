# AGENTS.md - Instructions pour les contributeurs et agents IA

Ce fichier contient les instructions et conventions spécifiques à ce projet **Easy API Core** pour les développeurs et agents IA.

## Structure du projet

```
easy-api-core/
├── Framework/                    # Code source (namespace EasyApiCore\\)
│   ├── Command/                  # Commandes Symfony abstraites
│   │   └── AbstractCommand.php
│   ├── Form/                     # Types de formulaires et utilitaires
│   │   └── Type/
│   │       └── AbstractApiType.php
│   ├── Model/                    # Configuration des entités
│   │   ├── EntityConfiguration.php  # Configuration d'une entité
│   │   └── EntityField.php         # Configuration d'un champ d'entité
│   └── Util/                     # Classes utilitaires
│       ├── ApiProblem.php        # Gestion des erreurs API
│       ├── CoreUtilsTrait.php    # Trait utilitaire pour les contrôleurs
│       ├── Entity/               # Chargeurs de configuration entité
│       │   ├── EntityConfigLoader.php
│       │   └── DatabaseConfigurationLoader.php
│       ├── File/                 # Utilitaires de gestion de fichiers
│       │   ├── DirectoryManipulator.php
│       │   └── MimeUtil.php
│       ├── Forms/                # Sérialisation des formulaires
│       │   ├── FormSerializer.php
│       │   ├── SerializedForm.php
│       │   └── SerializedFormField.php
│       └── String/               # Utilitaires de manipulation de strings
│           ├── CaseConverter.php
│           └── Inflector.php
├── DependencyInjection/          # Configuration du bundle Symfony
│   ├── Configuration.php
│   └── EasyApiCoreExtension.php
├── docker-compose.yml            # Configuration Docker
├── Dockerfile                   # Image Docker Alpine PHP 8.4
├── composer.json                # Dépendances Composer
├── phpunit.xml.dist             # Configuration PHPUnit
├── Makefile                     # Commandes utiles
├── AGENTS.md                    # Ce fichier
└── tests/                       # Tests unitaires (220 tests, 578 assertions)
    ├── bootstrap.php
    ├── README.md
    ├── run-tests.sh
    ├── DependencyInjection/
    │   ├── ConfigurationTest.php
    │   └── EasyApiCoreExtensionTest.php
    └── Framework/
        ├── Command/
        │   └── AbstractCommandTest.php
        ├── Form/
        │   └── Type/
        │       └── AbstractApiTypeTest.php
        ├── Model/
        │   ├── EntityConfigurationTest.php
        │   └── EntityFieldTest.php
        └── Util/
            ├── ApiProblemTest.php
            ├── CoreUtilsTraitTest.php
            ├── Entity/
            │   ├── EntityConfigLoaderTest.php
            │   └── DatabaseConfigurationLoaderTest.php
            ├── File/
            │   ├── DirectoryManipulatorTest.php
            │   └── MimeUtilTest.php
            ├── Forms/
            │   ├── FormSerializerTest.php
            │   ├── SerializedFormTest.php
            │   └── SerializedFormFieldTest.php
            └── String/
                ├── CaseConverterTest.php
                └── InflectorTest.php
```

## Environnement de développement

### Prérequis
- Docker et Docker Compose
- Git

### Démarrage rapide

```bash
# Cloner le dépôt
git clone <repository> && cd easy-api-core

# Démarrer le conteneur
docker compose up -d

# Installer les dépendances (avec dev)
docker compose exec app composer install

# Exécuter les tests
make test
```

## Tests unitaires

### État actuel
- **220 tests** / **578 assertions**
- **18/18 fichiers ont des tests**
- **2 tests skippés** (méthodes avec `exit()` dans EntityConfigLoader)

### Couverture de code réelle (mesurée avec Xdebug)

```
Summary:
  Classes: 33.33% (6/18)
  Methods: 72.73% (184/253)
  Lines:   34.28% (400/1167)
```

**Classes avec excellente couverture (90%+ lines)** :
- AbstractCommand, Configuration, CoreUtilsTrait, SerializedForm, CaseConverter, Inflector, SerializedFormField, EntityConfiguration, ApiProblem, AbstractApiType

**Classes avec couverture faible (<50% lines)** :
- EntityField (30.11%), FormSerializer (6.98%), EntityConfigLoader (7.25%)
- MimeUtil (0%), FormFieldSerializerConfigurationSetterTrait (0%)

### Exécution

```bash
# Tous les tests
docker compose exec app ./vendor/bin/phpunit --configuration phpunit.xml.dist

# Ou via Makefile
make test

# Avec couverture HTML (Xdebug requis)
make test-coverage-html

# Rebuild + couverture en une commande
make coverage

# Un seul fichier
docker compose exec app ./vendor/bin/phpunit tests/Framework/Util/ApiProblemTest.php

# Filtrer par nom
docker compose exec app ./vendor/bin/phpunit --filter "testMethodName"
```

### Générer le rapport de couverture

```bash
# Option 1 : Si le conteneur est déjà build avec Xdebug
make test-coverage-html

# Option 2 : Rebuild complet + couverture
make coverage

# Option 3 : Manuellement
docker compose build --no-cache
docker compose up -d
docker compose exec app composer install
docker compose exec app ./vendor/bin/phpunit --coverage-html coverage

# Le rapport est généré dans: coverage/index.html
# Ouvrir dans le navigateur: open coverage/index.html
```

### Ajouter un nouveau test

1. Créer un fichier `tests/<Chemin>/<Classe>Test.php`
2. Étendre `PHPUnit\Framework\TestCase`
3. Utiliser le namespace `EasyApiCore\Tests\<Chemin>`
4. L'autoload-dev est déjà configuré dans composer.json

### Bonnes pratiques

- **Nommage** : `test<Méthode><Scénario>` ou `<méthode>_<scénario>_returns_<résultat>`
- **Isolation** : Chaque test doit être indépendant
- **Clarté** : Un test = un cas de test spécifique
- **Mock** : Utiliser les mocks PHPUnit pour les dépendances externes
- **Classes abstraites/traits** : Créer une classe concrète de test dans le même fichier

### Classes abstraites et traits

Pour tester les classes abstraites et traits, créer une classe concrète de test :

```php
// Exemple pour un trait
class TestClassUsingTrait
{
    use MyTrait;
    // Implémenter les méthodes abstraites
    // Ajouter des wrappers publics pour les méthodes protégées
}

// Exemple pour une classe abstraite
class ConcreteTestClass extends AbstractClass
{
    // Implémenter les méthodes abstraites
}
```

## Conventions de codage

### Style PHP

Ce projet utilise PHP-CS-Fixer avec la configuration `.php-cs`.

```bash
# Appliquer les corrections
composer clean-code

# Ou via Docker
docker compose exec app composer clean-code
```

### Standards respectés
- PSR-4 pour l'autoloading
- PSR-12 pour le style de code
- Noms de classes en PascalCase
- Noms de méthodes en camelCase
- Noms de variables en camelCase ou snake_case selon le contexte
- Constantes en UPPER_SNAKE_CASE

### PHP Version
- **Minimum** : PHP 8.3
- **Target** : PHP 8.4 (Dockerfile)
- **Type hints** : Utiliser les types stricts (`string`, `int`, `bool`, etc.)
- **Return types** : Toujours spécifier le type de retour
- **Nullable** : Utiliser `?Type` au lieu de `Type|null` pour les paramètres

### Interfaces et Dépendances

- **Container** : Utiliser `Symfony\Component\DependencyInjection\ContainerInterface` (pas PSR-11) pour accéder à `getParameter()`
- **Doctrine DBAL** : Version 4.x - utiliser `fetchAllAssociative()` au lieu de `fetchAll(\PDO::FETCH_ASSOC)`
- **Doctrine ORM** : Supporte 2.7+ et 3.x

## Symfony Bundle

### Configuration

Le bundle expose la configuration via `EasyApiCoreExtension` et peut être configuré dans `config/packages/easy_api_core.yaml` :

```yaml
easy_api_core:
    inheritance: []
```

### Paramètres disponibles

- `easy_api_maker.inheritance.*` - Configuration de l'héritage pour les générateurs

### Utilisation dans un projet Symfony

1. Installer via Composer : `composer require citizen63000/easy-api-core`
2. Ajouter à `config/bundles.php` : `EasyApiCore\EasyApiCore::class => ['all' => true]`

## Documentation des classes principales

### EasyApiCore\Util\ApiProblem

Gère la normalisation des erreurs API selon le standard [application/problem+json](https://tools.ietf.org/html/draft-nottingham-http-problem-06).

**Constantes d'erreur** :
- `UNEXPECTED_ERROR` : Erreur inattendue
- `FORM_EXTRA_FIELDS_ERROR` : Champs supplémentaires dans le formulaire
- `INVALID_FORMAT` : Format invalide
- `ROUTE_NOT_FOUND` : Route non trouvée
- `ENTITY_NOT_FOUND` : Entité non trouvée
- `FORBIDDEN` : Accès interdit
- Et beaucoup d'autres pour JWT, utilisateurs, etc.

### EasyApiCore\Util\String\CaseConverter

Conversion entre différents formats de casse :
- `snake_case` ↔ `PascalCase`
- `snake_case` ↔ `camelCase`
- `spinal-case` ↔ `PascalCase`

**Note** : `convertToSpinalCase()` et `convertToSnakeCase()` produisent des doubles séparateurs avec camelCase (bug connu).

### EasyApiCore\Util\String\Inflector

Pluralisation et singularisation de mots anglais via `EnglishInflector`.

**Note** : Certaines singularisations sont incorrectes (ex: `oranges` → `orang`).

### EasyApiCore\Model\EntityConfiguration

Représente la configuration d'une entité Doctrine avec :
- Nom de l'entité, nom de table, schema
- Liste des champs (EntityField)
- Configuration d'héritage
- Informations de repository

### EasyApiCore\Model\EntityField

Représente un champ d'entité avec :
- Nom, type (PHP et Doctrine)
- Longueur, précision, échelle
- Relation (OneToMany, ManyToOne, etc.)
- Valeur par défaut
- Et beaucoup d'autres propriétés

### EasyApiCore\Util\Forms\FormSerializer

Sérialise les formulaires Symfony en objets `SerializedForm` pour exposition API.

**Méthode statique utile** : `orderingFields(array $order, array $fields)` pour ordonner les champs.

### EasyApiCore\Util\Forms\SerializedForm / SerializedFormField

Objets de transfert pour la sérialisation des formulaires.
- `SerializedForm` : Contient les champs et métadonnées du formulaire
- `SerializedFormField` : Représente un champ avec type, widget, validation, conditions, etc.

### EasyApiCore\Util\Entity\EntityConfigLoader

Charge la configuration d'entités depuis les annotations Doctrine ou la base de données.

**Note** : Certaines méthodes contiennent des `exit()` qui terminent l'exécution (problème connu).

### EasyApiCore\Util\Entity\DatabaseConfigurationLoader

Charge la structure de tables depuis la base de données (colonnes, index, relations).

**Compatibilité** : Utilise DBAL 4.x (`fetchAllAssociative()`).

### EasyApiCore\Util\CoreUtilsTrait

Trait fournissant des utilitaires Doctrine et container pour les contrôleurs/commandes.

**Dépendances requises** :
- `getDoctrine(): ?ManagerRegistry`
- `getContainer(): ContainerInterface` (Symfony DI, pas PSR-11)

### EasyApiCore\Command\AbstractCommand

Classe de base pour les commandes Symfony Console avec accès Doctrine et container.

### EasyApiCore\Form\Type\AbstractApiType

Classe de base pour les types de formulaires API avec support des groupes de validation conditionnels.

## Git Workflow

### Branches
- `main` : Branche principale (protégée)
- `feature/*` : Nouvelles fonctionnalités
- `fix/*` : Corrections de bugs
- `refactor/*` : Refactoring de code

### Commits
- Utiliser des messages clairs et descriptifs
- Préfixer avec : `feat:`, `fix:`, `refactor:`, `docs:`, `test:`, `chore:`
- Exemple : `feat: add ApiProblem toArray method`

### Pull Requests
- Toujours créer une PR pour les modifications
- Inclure une description détaillée
- Lier aux issues si applicable
- Les tests doivent passer avant merge (220 tests)

## Outils disponibles

### Dans le conteneur Docker
- PHP 8.4 avec extensions : intl, pdo_mysql, zip, **xdebug** (mode coverage)
- Composer
- Git
- PHPUnit 9.6

### Commandes Makefile

```bash
make help              # Afficher l'aide
make install           # Installer les dépendances (prod)
make install-dev       # Installer les dépendances (avec dev)
make test              # Exécuter les tests
make test-coverage     # Tests avec couverture texte
make test-coverage-html # Tests avec couverture HTML
make clean-code        # Appliquer PHP-CS-Fixer
make start             # Démarrer le conteneur
make stop              # Arrêter le conteneur
make shell             # Shell dans le conteneur (docker compose exec)
make connect           # Shell interactif (docker exec -it)
make clean             # Nettoyer les fichiers générés
```

### Commandes Docker directes

```bash
# Démarrer le conteneur
docker compose up -d

# Exécuter une commande
docker compose exec app <command>

# Shell interactif
docker exec -it easy-api-core-app sh

# Voir les logs
docker compose logs -f
```

## Contribution

1. Forker le dépôt
2. Créer une branche (`git checkout -b feature/nouvelle-fonctionnalite`)
3. Commiter vos changements (`git commit -m 'feat: description'`)
4. Pousser la branche (`git push origin feature/nouvelle-fonctionnalite`)
5. Ouvrir une Pull Request

## Problèmes connus

### Bugs à corriger
1. **CaseConverter** : `convertToSpinalCase()` et `convertToSnakeCase()` produisent des doubles séparateurs avec camelCase
2. **Inflector** : Singularisation incorrecte pour certains mots (ex: `oranges` → `orang`)
3. **EntityConfigLoader** : Méthodes `createEntityConfigFromEntityFullName()` contiennent des `exit()` qui terminent l'exécution
4. **Getters typés** : Plusieurs getters retournent `string`/`bool` alors que les propriétés peuvent être `null` (ex: `EntityField::getName()`, `SerializedForm::getName()`)

### Limitations des tests
- 2 tests skippés dans `EntityConfigLoaderTest` à cause des `exit()`
- Configuration phpunit.xml.dist compatible PHPUnit 9.6
- **Xdebug installé** : Couverture réelle mesurée à **34.28% des lignes** (400/1167)

### Environnement
- Le conteneur Docker utilise PHP 8.4, mais le projet supporte PHP 8.3+
- Certaines classes ont des dépendances sur Symfony et Doctrine qui nécessitent des mocks dans les tests unitaires

## Ressources utiles

- [Documentation Symfony](https://symfony.com/doc/current/index.html)
- [Doctrine ORM](https://www.doctrine-project.org/projects/orm.html)
- [Doctrine DBAL 4.x Upgrade](https://github.com/doctrine/dbal/blob/4.x/UPGRADE.md)
- [PHPUnit Documentation](https://phpunit.readthedocs.io/)
- [PSR-4 Autoloading](https://www.php-fig.org/psr/psr-4/)
- [PSR-12 Coding Style](https://www.php-fig.org/psr/psr-12/)

## Pour les agents IA

### Tâches prioritaires
1. **Tests** : Toujours créer des tests unitaires pour les nouvelles fonctionnalités
2. **Documentation** : Commenter le code complexe et mettre à jour ce fichier
3. **Style** : Respecter le `.php-cs` et exécuter `composer clean-code`
4. **Validation** : Toujours exécuter `make test` avant de terminer (220 tests doivent passer)

### Ce que vous pouvez faire sans autorisation
- Lire les fichiers du projet
- Explorer la structure
- Proposer des modifications dans une PR
- Exécuter les tests
- Corriger les bugs mineurs

### Ce qui nécessite une autorisation explicite
- Publier une nouvelle version
- Modifier la branche main directement
- Modifier les configurations de production
- Supprimer des fichiers ou dossiers
- Corriger les bugs majeurs listés dans "Problèmes connus"

### Processus de développement recommandé
1. Analyser le code existant et les tests existants
2. Créer les tests unitaires **avant** d'implémenter
3. Implémenter la fonctionnalité
4. Vérifier que tous les tests passent (`make test`)
5. Vérifier le style avec `composer clean-code`
6. Documenter les changements (mettre à jour AGENTS.md si nécessaire)
7. Soumettre une PR

### Points d'attention spécifiques
- **Ne pas modifier** le Dockerfile (conteneur de dev, sources montées en volume)
- **Utiliser** `docker compose exec app` pour les commandes dans le conteneur
- **Vérifier** la compatibilité DBAL 4.x lors de modifications Doctrine
- **Utiliser** `Symfony\Component\DependencyInjection\ContainerInterface` pour `getParameter()`
