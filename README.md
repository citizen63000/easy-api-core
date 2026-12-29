# Easy API Core

A Symfony bundle providing core utilities for REST API development. This bundle offers tools for entity configuration, form serialization, command abstractions, and various utilities to accelerate API development.

> Source code lives in `Framework/`, mapped to the `EasyApiCore\` namespace (PSR-4: `"EasyApiCore\\": "Framework/"`), so `EasyApiCore\Util\ApiProblem` = `Framework/Util/ApiProblem.php`.

## Installation in a third-party project

### 1. Installation via Composer

```bash
composer require citizen63000/easy-api-core
```

Requires PHP >= 8.3, Doctrine ORM 2.7+/3.x (via doctrine-bundle), Symfony 6.4/7.x/8.0 components (console, form, serializer, validator), plus `nelmio/api-doc-bundle`, `ramsey/uuid-doctrine`, `fakerphp/faker` and `psr/cache`.

### 2. Bundle Configuration

Add the bundle to `config/bundles.php`:

```php
<?php

return [
    // ... other bundles
    EasyApiCore\EasyApiCore::class => ['all' => true],
];
```

### 3. Configuration

The configuration file `config/packages/easy_api_core.yaml` is optional. The configuration tree currently only defines an `inheritance` section (used by code generators; empty by default), and the extension exposes the resolved values as container parameters under the `easy_api_maker.*` prefix:

```yaml
easy_api_core:
    inheritance: []    # inheritance map used by generators (empty by default)
```

Note: the `user_class` parameter (`easy_api.user_class`) belongs to the companion **easy-api-bundle** (`easy_api:` config key), not to this bundle.

## Features

### Entity Configuration

Load and introspect entity metadata from Doctrine attributes or the database schema into `Model\EntityConfiguration` / `Model\EntityField` objects:

```php
use EasyApiCore\Util\Entity\EntityConfigLoader;

// From entity class
$config = EntityConfigLoader::createEntityConfigFromEntityFullName(App\Entity\Product::class);

// From database table
$config = EntityConfigLoader::createEntityConfigFromDatabase($entityManager, 'Product', 'products');

// Other entry points
$config = EntityConfigLoader::findAndCreateFromEntityName('Product');
$config = EntityConfigLoader::createEntityConfigFromAnnotations($filepath, App\Entity\Product::class);
$shortType = EntityConfigLoader::getShortEntityType(App\Entity\Product::class);
```

For raw schema introspection (columns, indexes, relations of a table):

```php
use EasyApiCore\Util\Entity\DatabaseConfigurationLoader;

$loader = new DatabaseConfigurationLoader($entityManager);
$columns   = $loader->load('products', 'public'); // loadColumns / loadIndexes / loadRelations
```

### Form Serialization

Serialize Symfony forms for frontend consumption (useful for dynamic form generation, e.g. the `describe_form` endpoint). `FormSerializer` also implements Nelmio ApiDoc's `ModelRegistry`-compatible `supports(Model)`:

```php
use EasyApiCore\Util\Forms\FormSerializer;

$serializer = new FormSerializer($formFactory, $router, $doctrine);
$form = $formFactory->create(ProductType::class);
$serializedForm = $serializer->normalize($form); // SerializedForm
```

The result is a `Util\Forms\SerializedForm` (name, route, parentType, inCollection, fields) whose fields are `Util\Forms\SerializedFormField` objects exposing: name, label, placeholder, key, type, format, required, conditions, validationGroups, conditionedFields, sub-form (`form`), parent form, `values` (choices for choice/entity fields), widget, defaultValue, group, attr, discriminator, dynamicChoices, referential flag.

This is also what **easy-api-tests** uses to auto-generate the default `DataSent/*.json` files at first run (each field gets a default value according to its serialized type).

### Abstract Form Type

`EasyApiCore\Form\Type\AbstractApiType` is the base class for API form types: static `$dataClass`, static `$groupsConditions` for conditional validation groups (`'name.blank' => ['refType.code in' => ['type_1', 'type_2']]`), with `getGroupsConditions()`, `getGroupConditions($group)`, `getConditionalFields()`, `getValidationGroups($entity)`, `configureOptions()` and `getBlockPrefix()`.

### Abstract Command

Base class for console commands with a timestamped logging helper:

```php
use EasyApiCore\Command\AbstractCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class MyCommand extends AbstractCommand
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->writeLog($output, 'Processing...');

        return Command::SUCCESS;
    }
}
```

`AbstractCommand` provides `writeLog()`. Dependencies must be injected into the concrete command instead of using an embedded container.

### Core Utilities Trait

Provides shortcuts for common operations in controllers or services (requires the using class to implement `getDoctrine()`, `getParameter()` and `getContainer()`). `getContainer()` must return a PSR-11 `ContainerInterface`; Symfony containers and service locators are supported.

`DoctrineTrait` and `ParameterTrait` are optional implementations that a using class can compose to satisfy the first two contracts. They are not composed by `CoreUtilsTrait`. `ParameterTrait` first uses a Symfony DI container directly. For any other PSR-11 container, it falls back to the `parameter_bag` service, which must implement `ContainerBagInterface`. It throws `UnexpectedValueException` if that service is invalid and `LogicException` when neither a Symfony container nor a locator providing `parameter_bag` is available. `DoctrineTrait` and `getCache()` support PSR-11 containers. The `doctrine` service must implement `ManagerRegistry`, and the `easy_api.user_class` parameter must be a string:

```php
use EasyApiCore\Util\CoreUtilsTrait;
use EasyApiCore\Util\DoctrineTrait;
use EasyApiCore\Util\ParameterTrait;
use Symfony\Component\DependencyInjection\ContainerInterface;

class MyService
{
    use CoreUtilsTrait;
    use DoctrineTrait;
    use ParameterTrait;

    public function __construct(private ContainerInterface $container)
    {
    }

    protected function getContainer(): ContainerInterface
    {
        return $this->container;
    }

    public function saveProduct(Product $product): void
    {
        $this->persistAndFlush($product);
    }
}
```

Methods: `getEntityManager()`, `getRepository()`, `persistAndFlush()`, `removeAndFlush()`, `getUserClassname()`, `getCache()`.

### String Utilities

Case conversion and pluralization helpers:

```php
use EasyApiCore\Util\String\CaseConverter;
use EasyApiCore\Util\String\Inflector;

// Case conversion
$camelCase = CaseConverter::convertSnakeCaseToCamelCase('my_variable');   // myVariable
$snakeCase = CaseConverter::convertCamelCaseToSnakeCase('myVariable');    // my_variable
// also: convertSnakeCaseToPascalCase, convertSpinalCaseToPascalCase,
// convertDelimitedTextToPascalCase, convertToSpinalCase, convertPascalCaseToSpinalCase, convertToSnakeCase

// Pluralization
$plural = Inflector::pluralize('product');    // products
$singular = Inflector::singularize('products'); // product
```

### File Utilities

```php
use EasyApiCore\Util\File\MimeUtil;
use EasyApiCore\Util\File\DirectoryManipulator;

$extensions = MimeUtil::mimeToExtensions('image/png');   // ['png', ...]
$extensions = MimeUtil::getMimesExtentions(['image/png']);

DirectoryManipulator::createDirectoriesOfPath('/path/to/dir', 0750);
DirectoryManipulator::deleteDirectory('/path/to/dir');
```

### API Problem Responses

Standardized error responses following RFC 7807:

```php
use EasyApiCore\Util\ApiProblem;
use Symfony\Component\HttpFoundation\Response;

$error = new ApiProblem(Response::HTTP_NOT_FOUND, 'Product not found');
$error->set('extra', 'data');            // optional extra data
$array = $error->toArray();              // ['errors' => [...], 'extra' => 'data']
$status = $error->getStatusCode();
```

Constructor: `__construct(int $statusCode, string|array $errors, bool $prefix = true)` — error messages are normalized (prefixed) unless `$prefix` is false.

## Available Components

| Component | Description |
|-----------|-------------|
| `Command\AbstractCommand` | Base console command with timestamped logging (`writeLog`) |
| `Form\Type\AbstractApiType` | Base form type with conditional validation groups (`$groupsConditions`) |
| `Model\EntityConfiguration` / `Model\EntityField` | Entity metadata models |
| `Util\CoreUtilsTrait` | Common utilities for services/controllers (`persistAndFlush`, `getRepository`, `getCache`, ...) |
| `Util\Entity\EntityConfigLoader` | Entity metadata introspection from class, annotations or database |
| `Util\Entity\DatabaseConfigurationLoader` | Database schema introspection (columns, indexes, relations) |
| `Util\Forms\FormSerializer` | Symfony form serialization into `SerializedForm` (also used by easy-api-tests to generate test data) |
| `Util\Forms\SerializedForm` / `SerializedFormField` | Serialized form/field models for frontend consumption |
| `Util\Forms\FormFieldSerializerConfigurationSetterTrait` | Per-type serialized field configuration (text, textarea, number, integer, hidden, date, datetime, time, choice, checkbox, password, collection, entity, file) |
| `Util\String\CaseConverter` | String case conversion utilities (snake/camel/Pascal/spinal) |
| `Util\String\Inflector` | Word pluralization/singularization |
| `Util\ApiProblem` | Standardized API error responses (RFC 7807 style) |
| `Util\File\MimeUtil` | MIME type utilities |
| `Util\File\DirectoryManipulator` | Directory operations |

## Local Development with Docker

### Prerequisites

- Docker and Docker Compose installed

### Installation for Development

1. **Clone the repository:**
   ```bash
   git clone https://github.com/citizen63000/easy-api-core.git
   cd easy-api-core
   ```

2. **Start the Docker environment:**
   ```bash
   docker compose up -d
   ```

3. **Install dependencies:**
   ```bash
   docker compose exec app composer install
   ```

### Development Commands

#### Check code style
```bash
docker compose exec app vendor/bin/php-cs-fixer fix --dry-run --diff
```

#### Fix code style
```bash
docker compose exec app composer clean-code
```

#### Access the container for debugging
```bash
docker compose exec app sh
```

### Development Project Structure

```
easy-api-core/
├── EasyApiCore.php              # Bundle definition
├── DependencyInjection/         # Symfony configuration
│   ├── EasyApiCoreExtension.php
│   └── Configuration.php
├── Framework/                   # Source code (PSR-4 root for EasyApiCore\)
│   ├── Command/                 # Console commands
│   │   └── AbstractCommand.php
│   ├── Form/                    # Form types
│   │   └── Type/
│   │       └── AbstractApiType.php
│   ├── Model/                   # Data models
│   │   ├── EntityConfiguration.php
│   │   └── EntityField.php
│   └── Util/                    # Utilities
│       ├── CoreUtilsTrait.php
│       ├── ApiProblem.php
│       ├── Entity/              # Entity utilities
│       ├── Forms/               # Form utilities
│       ├── String/              # String utilities
│       └── File/                # File utilities
├── docker-compose.yml           # Docker configuration
├── Dockerfile                   # PHP Docker image
└── README.md
```

### Contribution workflow

1. Create a feature branch
2. Develop your feature
3. Check code style with `php-cs-fixer`
4. Commit changes
5. Create a Pull Request

## Compatibility

- PHP >= 8.3
- Symfony 6.4, 7.x, 8.0
- Symfony TypeInfo 7.4 / 8.0
- NelmioApiDocBundle 5.14+
- Doctrine ORM 2.7+ / 3.x

## Support

- **Issues:** [GitHub Issues](https://github.com/citizen63000/easy-api-core/issues)
- **Documentation:** This README and docblocks in the code

## License

MIT License - see [LICENSE](LICENSE) file for details.
