# AGENTS.md - Instructions pour les contributeurs et agents IA

Ce fichier complète le [README.md](README.md) avec les instructions et conventions spécifiques aux contributeurs et agents IA d'**Easy API Core**. Il ne répète pas la documentation générale du projet.

## Documentation de référence

- [README.md](README.md) : installation, configuration du bundle, fonctionnalités, composants, structure du projet, développement local avec Docker, contribution et compatibilité.
- [tests/README.md](tests/README.md) : structure des tests, commandes PHPUnit, couverture de code et ajout de tests.
- [Makefile](Makefile) : commandes disponibles pour le développement et la validation.

## Conventions de codage

### Style PHP

Ce projet utilise PHP-CS-Fixer avec la configuration `.php-cs`. Les commandes de vérification et de correction du style sont documentées dans le [README.md](README.md#local-development-with-docker).

### Standards respectés

- PSR-4 pour l'autoloading
- PSR-12 pour le style de code
- Noms de classes en PascalCase
- Noms de méthodes en camelCase
- Noms de variables en camelCase ou snake_case selon le contexte
- Constantes en UPPER_SNAKE_CASE

### PHP et dépendances

Les versions de PHP, Symfony et Doctrine supportées sont indiquées dans la section [Compatibility](README.md#compatibility) du README.

- **Type hints** : utiliser les types stricts (`string`, `int`, `bool`, etc.)
- **Return types** : toujours spécifier le type de retour
- **Nullable** : utiliser `?Type` au lieu de `Type|null` pour les paramètres
- **Container** : `ParameterTrait` utilise d’abord le conteneur Symfony DI, puis le service PSR-11 `parameter_bag` implémentant `ContainerBagInterface` ; lever `UnexpectedValueException` si ce service est invalide et `LogicException` si aucun mécanisme n’est disponible
- **Doctrine DBAL** : version 4.x, utiliser `fetchAllAssociative()` au lieu de `fetchAll(\PDO::FETCH_ASSOC)`

## Tests unitaires

Les commandes d'exécution, de filtrage et de génération de la couverture sont documentées dans [tests/README.md](tests/README.md).

### État actuel

- **342 tests** / **955 assertions**
- **20/20 fichiers ont des tests**
- **2 tests skippés** (méthodes avec `exit()` dans EntityConfigLoader)

### Couverture de code réelle (mesurée avec Xdebug)

```
Summary:
  Classes: 45.00% (9/20)
  Methods: 87.60% (219/250)
  Lines:   69.60% (822/1181)
```

**Classes avec excellente couverture (90%+ lines)** :
- AbstractCommand, Configuration, CoreUtilsTrait, DoctrineTrait, ParameterTrait, SerializedForm, CaseConverter, Inflector, SerializedFormField, EntityConfiguration, ApiProblem, AbstractApiType, DirectoryManipulator, MimeUtil

**Classes avec couverture faible (<50% lines)** :
- EntityConfigLoader (7.77%), FormSerializer (47.98%)

### Conventions supplémentaires

- **Nommage** : `test<Méthode><Scénario>` ou `<méthode>_<scénario>_returns_<résultat>`
- **Classes abstraites/traits** : créer une classe concrète de test dans le même fichier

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

## Git Workflow

Le workflow général de contribution est décrit dans le [README.md](README.md#contribution-workflow). Les règles suivantes le précisent pour ce projet.

### Branches

- `main` : branche principale (protégée)
- `feature/*` : nouvelles fonctionnalités
- `fix/*` : corrections de bugs
- `refactor/*` : refactoring de code

### Commits

- Utiliser des messages clairs et descriptifs
- Préfixer avec : `feat:`, `fix:`, `refactor:`, `docs:`, `test:`, `chore:`
- Exemple : `feat: add ApiProblem toArray method`

### Pull Requests

- Toujours créer une PR pour les modifications
- Inclure une description détaillée
- Lier aux issues si applicable
- Les tests doivent passer avant merge (342 tests)

## Problèmes connus

### Bugs à corriger

1. **CaseConverter** : `convertToSpinalCase()` et `convertToSnakeCase()` produisent des doubles séparateurs avec camelCase
2. **Inflector** : singularisation incorrecte pour certains mots (ex: `oranges` donne `orang`)
3. **EntityConfigLoader** : méthodes `createEntityConfigFromEntityFullName()` contiennent des `exit()` qui terminent l'exécution
4. **Getters typés** : plusieurs getters retournent `string`/`bool` alors que les propriétés peuvent être `null` (ex: `EntityField::getName()`, `SerializedForm::getName()`)

### Limitations des tests

- 2 tests skippés dans `EntityConfigLoaderTest` à cause des `exit()`
- Configuration phpunit.xml.dist compatible PHPUnit 9.6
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

1. **Tests** : toujours créer des tests unitaires pour les nouvelles fonctionnalités
2. **Documentation** : commenter le code complexe et mettre à jour le README, le README des tests ou le présent fichier selon le sujet, sans dupliquer les informations
3. **Style** : respecter le `.php-cs` et exécuter les commandes de style documentées dans le README
4. **Validation** : toujours exécuter `make test` avant de terminer (342 tests doivent passer)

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
4. Vérifier que tous les tests passent avec les commandes documentées dans [tests/README.md](tests/README.md)
5. Vérifier le style avec les commandes documentées dans le [README.md](README.md#local-development-with-docker)
6. Documenter les changements dans le fichier de documentation concerné
7. Soumettre une PR

### Points d'attention spécifiques

- **Ne pas modifier** le Dockerfile (conteneur de dev, sources montées en volume)
- **Utiliser** `docker compose exec app` pour les commandes dans le conteneur
- **Vérifier** la compatibilité DBAL 4.x lors de modifications Doctrine
- **Utiliser** `Symfony\Component\DependencyInjection\ContainerInterface` pour `getParameter()`
