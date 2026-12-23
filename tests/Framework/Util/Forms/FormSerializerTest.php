<?php

namespace EasyApiCore\Tests\Framework\Util\Forms;

use Doctrine\Bundle\DoctrineBundle\Registry;
use EasyApiCore\Form\Type\AbstractApiType;
use EasyApiCore\Util\Forms\FormSerializer;
use EasyApiCore\Util\Forms\SerializedForm;
use EasyApiCore\Util\Forms\SerializedFormField;
use Nelmio\ApiDocBundle\Model\Model;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormConfigBuilderInterface;
use Symfony\Component\Form\FormFactory;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormTypeInterface;
use Symfony\Component\Form\ResolvedFormTypeInterface;
use Symfony\Component\Routing\Router;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Testable subclass exposing protected methods
 */
class TestableFormSerializer extends FormSerializer
{
    public function callParseForm(FormInterface $form, ?string $parentKey = null, ?string $parentType = null): SerializedForm
    {
        return $this->parseForm($form, $parentKey, $parentType);
    }

    public function callGetDoctrine(): Registry
    {
        return $this->getDoctrine();
    }

    public function setGroupsConditions(array $conditions): void
    {
        $reflection = new \ReflectionClass(FormSerializer::class);
        $property = $reflection->getProperty('groupsConditions');
        $property->setAccessible(true);
        $property->setValue($this, $conditions);
    }

    public function getGroupsConditions(): array
    {
        $reflection = new \ReflectionClass(FormSerializer::class);
        $property = $reflection->getProperty('groupsConditions');
        $property->setAccessible(true);
        return $property->getValue($this);
    }
}

class FormSerializerTest extends TestCase
{
    private FormFactory $formFactory;
    private Router $router;
    private Registry $doctrine;
    private TestableFormSerializer $serializer;

    protected function setUp(): void
    {
        $this->formFactory = $this->createMock(FormFactory::class);
        $this->router = $this->createMock(Router::class);
        $this->doctrine = $this->createMock(Registry::class);

        $this->serializer = new TestableFormSerializer(
            $this->formFactory,
            $this->router,
            $this->doctrine
        );
    }

    // ==================== Constructor & Getters ====================

    public function testConstructor(): void
    {
        $this->assertInstanceOf(FormSerializer::class, $this->serializer);
    }

    public function testGetDoctrine(): void
    {
        $this->assertSame($this->doctrine, $this->serializer->callGetDoctrine());
    }

    // ==================== supports() ====================

    public function testSupportsWithFormTypeInterface(): void
    {
        $propertyType = new \Symfony\Component\PropertyInfo\Type(
            \Symfony\Component\PropertyInfo\Type::BUILTIN_TYPE_OBJECT,
            false,
            TextType::class
        );
        $model = new Model($propertyType);

        $this->assertTrue($this->serializer->supports($model));
    }

    public function testSupportsWithNonFormType(): void
    {
        $propertyType = new \Symfony\Component\PropertyInfo\Type(
            \Symfony\Component\PropertyInfo\Type::BUILTIN_TYPE_OBJECT,
            false,
            \stdClass::class
        );
        $model = new Model($propertyType);

        $this->assertFalse($this->serializer->supports($model));
    }

    // ==================== Static factory methods ====================

    public function testGetSerializedFormInstance(): void
    {
        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getSerializedFormInstance');
        $method->setAccessible(true);

        $result = $method->invoke(null);

        $this->assertInstanceOf(SerializedForm::class, $result);
    }

    public function testGetSerializedFormFieldInstance(): void
    {
        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getSerializedFormFieldInstance');
        $method->setAccessible(true);

        $result = $method->invoke(null);

        $this->assertInstanceOf(SerializedFormField::class, $result);
    }

    // ==================== orderingFields() (existing tests kept) ====================

    public function testOrderingFieldsWithExactOrder(): void
    {
        $field1 = new SerializedFormField();
        $field1->setName('first');
        $field2 = new SerializedFormField();
        $field2->setName('second');
        $field3 = new SerializedFormField();
        $field3->setName('third');

        $fields = [$field1, $field2, $field3];
        $order = ['third', 'first', 'second'];

        $result = FormSerializer::orderingFields($order, $fields);

        $this->assertCount(3, $result);
        $this->assertEquals('third', $result[0]->getName());
        $this->assertEquals('first', $result[1]->getName());
        $this->assertEquals('second', $result[2]->getName());
    }

    public function testOrderingFieldsWithPartialOrder(): void
    {
        $field1 = new SerializedFormField();
        $field1->setName('first');
        $field2 = new SerializedFormField();
        $field2->setName('second');
        $field3 = new SerializedFormField();
        $field3->setName('third');

        $fields = [$field1, $field2, $field3];
        $order = ['second'];

        $result = FormSerializer::orderingFields($order, $fields);

        $this->assertCount(3, $result);
        $this->assertEquals('second', $result[0]->getName());
        $names = array_map(fn($f) => $f->getName(), $result);
        $this->assertContains('first', $names);
        $this->assertContains('third', $names);
    }

    public function testOrderingFieldsWithEmptyOrder(): void
    {
        $field1 = new SerializedFormField();
        $field1->setName('first');
        $field2 = new SerializedFormField();
        $field2->setName('second');

        $result = FormSerializer::orderingFields([], [$field1, $field2]);

        $this->assertCount(2, $result);
    }

    public function testOrderingFieldsWithEmptyArray(): void
    {
        $result = FormSerializer::orderingFields(['first', 'second'], []);

        $this->assertEmpty($result);
    }

    // ==================== getFieldLabel() (static private) ====================

    public function testGetFieldLabelWithLabelOption(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->with('label')->willReturn('custom_label');

        $field = new SerializedFormField();
        $field->setKey('form.field');

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getFieldLabel');
        $method->setAccessible(true);

        $result = $method->invoke(null, $config, $field);

        $this->assertEquals('form.custom_label.label', $result);
    }

    public function testGetFieldLabelWithoutLabelOption(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->with('label')->willReturn(null);

        $field = new SerializedFormField();
        $field->setKey('form.field');

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getFieldLabel');
        $method->setAccessible(true);

        $result = $method->invoke(null, $config, $field);

        $this->assertEquals('form.form.field.label', $result);
    }

    public function testGetFieldLabelWithEmptyLabel(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->with('label')->willReturn('');

        $field = new SerializedFormField();
        $field->setKey('');

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getFieldLabel');
        $method->setAccessible(true);

        $result = $method->invoke(null, $config, $field);

        $this->assertEquals('', $result);
    }

    // ==================== getFieldPlaceholder() (static private) ====================

    public function testGetFieldPlaceholderWithAttrPlaceholder(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->with('attr')->willReturn(['placeholder' => 'custom_placeholder']);

        $field = new SerializedFormField();
        $field->setKey('form.field');

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getFieldPlaceholder');
        $method->setAccessible(true);

        $result = $method->invoke(null, $config, $field);

        $this->assertEquals('form.custom_placeholder.placeholder', $result);
    }

    public function testGetFieldPlaceholderWithoutAttr(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->with('attr')->willReturn(null);

        $field = new SerializedFormField();
        $field->setKey('form.field');

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getFieldPlaceholder');
        $method->setAccessible(true);

        $result = $method->invoke(null, $config, $field);

        $this->assertEquals('form.form.field.placeholder', $result);
    }

    public function testGetFieldPlaceholderWithEmptyAttr(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->with('attr')->willReturn([]);

        $field = new SerializedFormField();
        $field->setKey('form.field');

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getFieldPlaceholder');
        $method->setAccessible(true);

        $result = $method->invoke(null, $config, $field);

        $this->assertEquals('form.form.field.placeholder', $result);
    }

    // ==================== getPrimaryColumnName() (static private) ====================

    public function testGetPrimaryColumnNameWithNonReferentialField(): void
    {
        $field = new SerializedFormField();
        $field->setName('user');

        $config = $this->createMock(FormConfigBuilderInterface::class);

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getPrimaryColumnName');
        $method->setAccessible(true);

        $result = $method->invoke(null, $field, $config);

        $this->assertEquals('id', $result);
    }

    public function testGetPrimaryColumnNameWithReferentialFieldAndIdProperty(): void
    {
        $field = new SerializedFormField();
        $field->setName('refCivilite');

        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->with('class')->willReturn(\stdClass::class);

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getPrimaryColumnName');
        $method->setAccessible(true);

        // stdClass doesn't have 'id' property, so it should return 'code'
        $result = $method->invoke(null, $field, $config);

        $this->assertEquals('code', $result);
    }

    public function testGetPrimaryColumnNameWithReferentialFieldAndInvalidClass(): void
    {
        $field = new SerializedFormField();
        $field->setName('refCivilite');

        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->with('class')->willReturn('NonExistent\Class');

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getPrimaryColumnName');
        $method->setAccessible(true);

        // Should fallback to 'id' on exception
        $result = $method->invoke(null, $field, $config);

        $this->assertEquals('id', $result);
    }

    // ==================== getBuiltinFormType() (static private) ====================

    public function testGetBuiltinFormTypeWithFormType(): void
    {
        $innerType = $this->createMock(FormTypeInterface::class);
        $resolvedType = $this->createMock(ResolvedFormTypeInterface::class);
        $resolvedType->method('getInnerType')->willReturn(new FormType());
        $resolvedType->method('getBlockPrefix')->willReturn('form');
        $resolvedType->method('getParent')->willReturn(null);

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getBuiltinFormType');
        $method->setAccessible(true);

        $result = $method->invoke(null, $resolvedType);

        $this->assertNull($result);
    }

    public function testGetBuiltinFormTypeWithCoreType(): void
    {
        $resolvedType = $this->createMock(ResolvedFormTypeInterface::class);
        $resolvedType->method('getInnerType')->willReturn(new TextType());
        $resolvedType->method('getBlockPrefix')->willReturn('text');
        $resolvedType->method('getParent')->willReturn(null);

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getBuiltinFormType');
        $method->setAccessible(true);

        $result = $method->invoke(null, $resolvedType);

        $this->assertSame($resolvedType, $result);
    }

    public function testGetBuiltinFormTypeWithEntityType(): void
    {
        $resolvedType = $this->createMock(ResolvedFormTypeInterface::class);
        $resolvedType->method('getInnerType')->willReturn($this->createMock(FormTypeInterface::class));
        $resolvedType->method('getBlockPrefix')->willReturn('entity');
        $resolvedType->method('getParent')->willReturn(null);

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getBuiltinFormType');
        $method->setAccessible(true);

        $result = $method->invoke(null, $resolvedType);

        $this->assertSame($resolvedType, $result);
    }

    public function testGetBuiltinFormTypeWithDocumentType(): void
    {
        $resolvedType = $this->createMock(ResolvedFormTypeInterface::class);
        $resolvedType->method('getInnerType')->willReturn($this->createMock(FormTypeInterface::class));
        $resolvedType->method('getBlockPrefix')->willReturn('document');
        $resolvedType->method('getParent')->willReturn(null);

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getBuiltinFormType');
        $method->setAccessible(true);

        $result = $method->invoke(null, $resolvedType);

        $this->assertSame($resolvedType, $result);
    }

    public function testGetBuiltinFormTypeWithCustomTypeAndNoParent(): void
    {
        $customType = $this->createMock(FormTypeInterface::class);
        $resolvedType = $this->createMock(ResolvedFormTypeInterface::class);
        $resolvedType->method('getInnerType')->willReturn($customType);
        $resolvedType->method('getBlockPrefix')->willReturn('custom');
        $resolvedType->method('getParent')->willReturn(null);

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getBuiltinFormType');
        $method->setAccessible(true);

        $result = $method->invoke(null, $resolvedType);

        $this->assertNull($result);
    }

    // ==================== getChildrenFieldsConditions() (static private) ====================

    public function testGetChildrenFieldsConditionsWithNonApiType(): void
    {
        $form = $this->createMock(FormInterface::class);
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $resolvedType = $this->createMock(ResolvedFormTypeInterface::class);
        $resolvedType->method('getInnerType')->willReturn(new TextType());
        $config->method('getType')->willReturn($resolvedType);
        $form->method('getConfig')->willReturn($config);

        $field = new SerializedFormField();
        $field->setName('test');

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getChildrenFieldsConditions');
        $method->setAccessible(true);

        $result = $method->invoke(null, $form, $field);

        $this->assertEquals([], $result);
    }

    // ==================== getValidationGroups() (private) ====================

    public function testGetValidationGroupsWithNoConstraints(): void
    {
        $form = $this->createMock(FormInterface::class);
        $formConfig = $this->createMock(FormConfigBuilderInterface::class);
        $resolvedType = $this->createMock(ResolvedFormTypeInterface::class);
        $resolvedType->method('getInnerType')->willReturn(new TextType());
        $formConfig->method('getType')->willReturn($resolvedType);
        $form->method('getConfig')->willReturn($formConfig);

        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->with('constraints')->willReturn(null);

        $field = new SerializedFormField();
        $field->setName('test');
        $field->setKey('form.test');

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getValidationGroups');
        $method->setAccessible(true);

        $result = $method->invoke($this->serializer, $form, $config, $field);

        $this->assertEquals([], $result);
    }

    public function testGetValidationGroupsWithBlankConstraint(): void
    {
        $form = $this->createMock(FormInterface::class);
        $formConfig = $this->createMock(FormConfigBuilderInterface::class);
        $resolvedType = $this->createMock(ResolvedFormTypeInterface::class);
        $resolvedType->method('getInnerType')->willReturn(new TextType());
        $formConfig->method('getType')->willReturn($resolvedType);
        $form->method('getConfig')->willReturn($formConfig);

        $blankConstraint = new Assert\Blank(groups: ['test.blank', 'other.group']);

        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->with('constraints')->willReturn([$blankConstraint]);

        $field = new SerializedFormField();
        $field->setName('test');
        $field->setKey('form.test');

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getValidationGroups');
        $method->setAccessible(true);

        $result = $method->invoke($this->serializer, $form, $config, $field);

        // The method replaces field name with field key in group names
        // 'test.blank' becomes 'form.test' -> str_replace('test', 'form.test', 'test.blank') = 'form.test.blank'
        $this->assertContains('form.test.blank', $result);
        $this->assertContains('other.group', $result);
    }

    // ==================== getDiscriminator() (private) ====================

    public function testGetDiscriminatorWithNonReferentialField(): void
    {
        $field = new SerializedFormField();
        $field->setName('user');

        $discriminatorEntity = new class {
            public function getId(): int
            {
                return 42;
            }
        };

        $entity = new class ($discriminatorEntity) {
            private $type;
            public function __construct($type) { $this->type = $type; }
            public function getType() { return $this->type; }
        };

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getDiscriminator');
        $method->setAccessible(true);

        $result = $method->invoke($this->serializer, $field, $entity, 'type');

        $this->assertEquals(42, $result);
    }

    public function testGetDiscriminatorWithReferentialField(): void
    {
        $field = new SerializedFormField();
        $field->setName('refCivilite');

        $discriminatorEntity = new class {
            public function getCode(): string
            {
                return 'MR';
            }
        };

        $entity = new class ($discriminatorEntity) {
            private $type;
            public function __construct($type) { $this->type = $type; }
            public function getType() { return $this->type; }
        };

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getDiscriminator');
        $method->setAccessible(true);

        $result = $method->invoke($this->serializer, $field, $entity, 'type');

        $this->assertEquals('MR', $result);
    }

    // ==================== getChoicesOfEntityField() (private) ====================

    public function testGetChoicesOfEntityFieldWithSimpleEntities(): void
    {
        $entity1 = new class {
            public function getId(): int { return 1; }
            public function __toString(): string { return 'Entity 1'; }
        };
        $entity2 = new class {
            public function getId(): int { return 2; }
            public function __toString(): string { return 'Entity 2'; }
        };

        $field = new SerializedFormField();
        $field->setName('user');

        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->with('attr')->willReturn(null);

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getChoicesOfEntityField');
        $method->setAccessible(true);

        $result = $method->invoke($this->serializer, [$entity1, $entity2], $field, $config);

        $this->assertCount(2, $result);
        $this->assertEquals(1, $result[0]['id']);
        $this->assertEquals('Entity 1', $result[0]['displayName']);
        $this->assertEquals(2, $result[1]['id']);
        $this->assertEquals('Entity 2', $result[1]['displayName']);
    }

    public function testGetChoicesOfEntityFieldWithReferentialField(): void
    {
        $entity = new class {
            public function getId(): int { return 1; }
            public function getCode(): string { return 'CODE1'; }
            public function __toString(): string { return 'Referential Entity'; }
        };

        $field = new SerializedFormField();
        $field->setName('refCivilite');

        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->willReturnCallback(function ($option) {
            return match ($option) {
                'attr' => null,
                'class' => \stdClass::class,
                default => null,
            };
        });

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getChoicesOfEntityField');
        $method->setAccessible(true);

        $result = $method->invoke($this->serializer, [$entity], $field, $config);

        $this->assertCount(1, $result);
        // For referential fields with stdClass (no 'id' property), primary is 'code'
        // So the array key is 'code' and the value is getId()
        $this->assertArrayHasKey('code', $result[0]);
        // The 'code' key contains the primary value (getId() = 1)
        // and then 'code' is overwritten by getCode() if referential
        // Actually looking at the code: $details[$primary] = $entity->getId()
        // Then if referential and !isset($details['code']), $details['code'] = $entity->getCode()
        // Since primary is 'code', $details['code'] is already set to getId(), so getCode() is NOT called
        $this->assertEquals(1, $result[0]['code']);
        $this->assertEquals('Referential Entity', $result[0]['displayName']);
    }

    public function testGetChoicesOfEntityFieldWithDiscriminator(): void
    {
        $discriminatorEntity = new class {
            public function getId(): int { return 10; }
        };

        $entity = new class ($discriminatorEntity) {
            private $category;
            public function __construct($category) { $this->category = $category; }
            public function getId(): int { return 1; }
            public function getCategory() { return $this->category; }
            public function __toString(): string { return 'Entity with discriminator'; }
        };

        $field = new SerializedFormField();
        $field->setName('item');

        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->with('attr')->willReturn(['discriminator' => 'category']);

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getChoicesOfEntityField');
        $method->setAccessible(true);

        $result = $method->invoke($this->serializer, [$entity], $field, $config);

        $this->assertCount(1, $result);
        $this->assertArrayHasKey('discriminator', $result[0]);
        $this->assertEquals(10, $result[0]['discriminator']);
    }

    // ==================== setConditions() (private) ====================

    public function testSetConditionsWithNoConditions(): void
    {
        $form = new SerializedForm();
        $field = new SerializedFormField();
        $field->setName('test');
        $field->setKey('form.test');
        $form->addField($field);

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('setConditions');
        $method->setAccessible(true);

        $result = $method->invoke($this->serializer, $form);

        $this->assertSame($form, $result);
        $this->assertEmpty($field->getConditions());
    }

    public function testSetConditionsWithInheritedConditions(): void
    {
        $form = new SerializedForm();
        $field = new SerializedFormField();
        $field->setName('test');
        $field->setKey('form.test');
        $form->addField($field);

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('setConditions');
        $method->setAccessible(true);

        $inheritedConditions = ['./other.field ==' => ['value1']];
        $result = $method->invoke($this->serializer, $form, $inheritedConditions);

        $this->assertSame($form, $result);
        $this->assertNotEmpty($field->getConditions());
    }

    // ==================== getFieldConditions() (private) ====================

    public function testGetFieldConditionsWithNoConditions(): void
    {
        $field = new SerializedFormField();
        $field->setName('test');
        $field->setKey('form.test');

        $parentForm = new SerializedForm();
        $field->setParentForm($parentForm);

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getFieldConditions');
        $method->setAccessible(true);

        $result = $method->invoke($this->serializer, $field, []);

        $this->assertEquals([], $result);
    }

    public function testGetFieldConditionsWithInheritedConditions(): void
    {
        $field = new SerializedFormField();
        $field->setName('test');
        $field->setKey('form.test');

        $parentForm = new SerializedForm();
        $field->setParentForm($parentForm);

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getFieldConditions');
        $method->setAccessible(true);

        $inheritedConditions = ['./other.field ==' => ['value1', 'value2']];
        $result = $method->invoke($this->serializer, $field, $inheritedConditions);

        $this->assertNotEmpty($result);
        $this->assertArrayHasKey('../other.field ==', $result);
    }

    public function testGetFieldConditionsWithParentInCollection(): void
    {
        $field = new SerializedFormField();
        $field->setName('test');
        $field->setKey('form.test');

        $parentForm = new SerializedForm();
        $parentForm->setParentType(SerializedForm::PARENT_TYPE_COLLECTION);
        $field->setParentForm($parentForm);

        $reflection = new \ReflectionClass(FormSerializer::class);
        $method = $reflection->getMethod('getFieldConditions');
        $method->setAccessible(true);

        $inheritedConditions = ['./other.field ==' => ['value1']];
        $result = $method->invoke($this->serializer, $field, $inheritedConditions);

        $this->assertNotEmpty($result);
        // Should use '../../' for collection parent
        $this->assertArrayHasKey('../../other.field ==', $result);
    }

    // ==================== parseForm() and normalize() ====================
    // Note: These methods require iterating over FormInterface which is complex to mock.
    // They are partially covered through integration tests.
    // The core logic is tested through the private methods above.
}
