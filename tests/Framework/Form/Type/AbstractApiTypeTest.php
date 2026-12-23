<?php

namespace EasyApiCore\Tests\Framework\Form\Type;

use EasyApiCore\Form\Type\AbstractApiType;
use EasyApiCore\Util\ApiProblem;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Concrete form type for testing AbstractApiType
 */
class TestApiType extends AbstractApiType
{
    protected static ?string $dataClass = 'App\Entity\User';

    protected static array $groupsConditions = [
        'name.blank' => [
            'refType.code in' => ['type_1', 'type_2'],
            'refNature.code in' => ['nat_1', 'nat_2'],
        ],
        'email.blank' => [
            'refType.code notin' => ['type_3'],
        ],
    ];

    public function callGetValidationGroups($entity): array
    {
        return $this->getValidationGroups($entity);
    }

    public static function callGetDataClassShortName(): string
    {
        return static::getDataClassShortName();
    }
}

/**
 * Another concrete form type with different configuration
 */
class AnotherTestApiType extends AbstractApiType
{
    protected static ?string $dataClass = 'App\Entity\Admin\Product';

    protected static array $groupsConditions = [];

    public function callGetValidationGroups($entity): array
    {
        return $this->getValidationGroups($entity);
    }
}

class AbstractApiTypeTest extends TestCase
{
    public function testGetGroupsConditions(): void
    {
        $conditions = TestApiType::getGroupsConditions();

        $this->assertIsArray($conditions);
        $this->assertArrayHasKey('name.blank', $conditions);
        $this->assertArrayHasKey('email.blank', $conditions);
    }

    public function testGetGroupConditions(): void
    {
        $conditions = TestApiType::getGroupConditions('name.blank');

        $this->assertIsArray($conditions);
        $this->assertArrayHasKey('refType.code in', $conditions);
        $this->assertEquals(['type_1', 'type_2'], $conditions['refType.code in']);
    }

    public function testGetGroupConditionsNonExistent(): void
    {
        $conditions = TestApiType::getGroupConditions('nonexistent');

        $this->assertNull($conditions);
    }

    public function testGetConditionalFields(): void
    {
        $conditionalFields = TestApiType::getConditionalFields();

        $this->assertIsArray($conditionalFields);
        // The method should return conditional fields based on groupsConditions
        $this->assertNotEmpty($conditionalFields);
    }

    public function testGetConditionalFieldsWithEmptyConditions(): void
    {
        $conditionalFields = AnotherTestApiType::getConditionalFields();

        $this->assertIsArray($conditionalFields);
        $this->assertEmpty($conditionalFields);
    }

    public function testGetValidationGroupsWithDefault(): void
    {
        $type = new TestApiType();
        $entity = new \stdClass();

        $groups = $type->callGetValidationGroups($entity);

        $this->assertContains('Default', $groups);
    }

    public function testGetValidationGroupsWithMatchingCondition(): void
    {
        $type = new TestApiType();

        // Create a mock entity with getRefType() method
        $refType = new class {
            public function getCode(): string
            {
                return 'type_1';
            }
        };

        $entity = new class ($refType) {
            private $refType;

            public function __construct($refType)
            {
                $this->refType = $refType;
            }

            public function getRefType()
            {
                return $this->refType;
            }
        };

        $groups = $type->callGetValidationGroups($entity);

        $this->assertContains('Default', $groups);
        $this->assertContains('name.blank', $groups);
    }

    public function testGetValidationGroupsWithNotInCondition(): void
    {
        $type = new TestApiType();

        $refType = new class {
            public function getCode(): string
            {
                return 'type_1';
            }
        };

        $entity = new class ($refType) {
            private $refType;

            public function __construct($refType)
            {
                $this->refType = $refType;
            }

            public function getRefType()
            {
                return $this->refType;
            }
        };

        $groups = $type->callGetValidationGroups($entity);

        $this->assertContains('Default', $groups);
        // email.blank should be added because type_1 is not in ['type_3']
        $this->assertContains('email.blank', $groups);
    }

    public function testGetBlockPrefix(): void
    {
        $type = new TestApiType();

        $prefix = $type->getBlockPrefix();

        $this->assertEquals('user', $prefix);
    }

    public function testGetDataClassShortName(): void
    {
        $shortName = TestApiType::callGetDataClassShortName();

        $this->assertEquals('user', $shortName);
    }

    public function testGetDataClassShortNameWithNestedNamespace(): void
    {
        $type = new AnotherTestApiType();

        $prefix = $type->getBlockPrefix();

        $this->assertEquals('product', $prefix);
    }

    public function testConfigureOptions(): void
    {
        $type = new TestApiType();
        $resolver = new OptionsResolver();

        $type->configureOptions($resolver);

        $options = $resolver->resolve([]);

        $this->assertArrayHasKey('csrf_protection', $options);
        $this->assertFalse($options['csrf_protection']);
        $this->assertArrayHasKey('extra_fields_message', $options);
        $this->assertEquals(ApiProblem::FORM_EXTRA_FIELDS_ERROR, $options['extra_fields_message']);
        $this->assertArrayHasKey('data_class', $options);
        $this->assertEquals('App\Entity\User', $options['data_class']);
        $this->assertArrayHasKey('validation_groups', $options);
    }

    public function testConfigureOptionsWithEmptyDataClass(): void
    {
        $type = new AnotherTestApiType();
        $resolver = new OptionsResolver();

        $type->configureOptions($resolver);

        $options = $resolver->resolve([]);

        $this->assertEquals('App\Entity\Admin\Product', $options['data_class']);
    }

    public function testExtendsAbstractType(): void
    {
        $type = new TestApiType();

        $this->assertInstanceOf(\Symfony\Component\Form\AbstractType::class, $type);
    }

    public function testStaticDataClassProperty(): void
    {
        $reflection = new \ReflectionClass(TestApiType::class);
        $property = $reflection->getProperty('dataClass');
        $property->setAccessible(true);

        $this->assertEquals('App\Entity\User', $property->getValue());
    }

    public function testStaticGroupsConditionsProperty(): void
    {
        $reflection = new \ReflectionClass(TestApiType::class);
        $property = $reflection->getProperty('groupsConditions');
        $property->setAccessible(true);

        $conditions = $property->getValue();
        $this->assertIsArray($conditions);
        $this->assertNotEmpty($conditions);
    }
}
