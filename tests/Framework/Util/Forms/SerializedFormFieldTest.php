<?php

namespace EasyApiCore\Tests\Framework\Util\Forms;

use EasyApiCore\Util\Forms\SerializedForm;
use EasyApiCore\Util\Forms\SerializedFormField;
use OpenApi\Attributes\Property;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Serializer\Attribute\Groups;

class SerializedFormFieldTest extends TestCase
{
    public function testInitialState(): void
    {
        $field = new SerializedFormField();

        $this->assertNull($field->getName());
        $this->assertNull($field->getLabel());
        $this->assertNull($field->getPlaceholder());
        $this->assertNull($field->getKey());
        $this->assertEquals('', $field->getType());
        $this->assertNull($field->getFormat());
        $this->assertFalse($field->isRequired());
        $this->assertEmpty($field->getConditions());
        $this->assertEmpty($field->getValidationGroups());
        $this->assertEmpty($field->getConditionedFields());
        $this->assertNull($field->getForm());
        $this->assertNull($field->getParentForm());
        $this->assertEmpty($field->getValues());
        $this->assertEquals('input', $field->getWidget());
        $this->assertEquals('', $field->getDefaultValue());
        $this->assertEquals('', $field->getGroup());
        $this->assertEmpty($field->getAttr());
        $this->assertEquals('', $field->getDiscriminator());
        $this->assertEmpty($field->getDynamicChoices());
    }

    public function testPropertyTypes(): void
    {
        $expectedTypes = [
            'name' => ['string', true],
            'label' => ['string', true],
            'placeholder' => ['string', true],
            'key' => ['string', true],
            'type' => ['string', false],
            'format' => ['string', true],
            'required' => ['bool', false],
            'conditions' => ['array', false],
            'validationGroups' => ['array', false],
            'conditionedFields' => ['array', false],
            'form' => [SerializedForm::class, true],
            'parentForm' => [SerializedForm::class, true],
            'values' => ['array', false],
            'widget' => ['string', true],
            'defaultValue' => ['mixed', true],
            'group' => ['string', true],
            'attr' => ['array', false],
            'discriminator' => ['string', true],
            'dynamicChoices' => ['array', false],
        ];

        foreach ($expectedTypes as $propertyName => [$typeName, $allowsNull]) {
            $property = new \ReflectionProperty(SerializedFormField::class, $propertyName);
            $type = $property->getType();

            $this->assertInstanceOf(\ReflectionNamedType::class, $type, $propertyName);
            $this->assertSame($typeName, $type->getName(), $propertyName);
            $this->assertSame($allowsNull, $type->allowsNull(), $propertyName);
        }
    }

    public function testDefaultValueGetterReturnType(): void
    {
        $method = new \ReflectionMethod(SerializedFormField::class, 'getDefaultValue');
        $type = $method->getReturnType();

        $this->assertInstanceOf(\ReflectionNamedType::class, $type);
        $this->assertSame('mixed', $type->getName());
        $this->assertTrue($type->allowsNull());
    }

    public function testNullableSettersAcceptNull(): void
    {
        $field = new SerializedFormField();
        $field->setLabel(null);
        $field->setFormat(null);
        $field->setParentForm();
        $field->setWidget(null);
        $field->setDefaultValue(null);
        $field->setGroup(null);
        $field->setDiscriminator(null);

        $this->assertNull($field->getLabel());
        $this->assertNull($field->getFormat());
        $this->assertNull($field->getParentForm());
        $this->assertNull($field->getWidget());
        $this->assertNull($field->getDefaultValue());
        $this->assertNull($field->getGroup());
        $this->assertNull($field->getDiscriminator());
    }

    public function testGroupsAttributes(): void
    {
        $expectedGroups = [
            'name' => ['public'],
            'label' => ['public'],
            'placeholder' => ['public'],
            'key' => ['public'],
            'type' => ['public'],
            'format' => ['public'],
            'required' => ['public'],
            'conditions' => ['public'],
            'validationGroups' => ['private'],
            'conditionedFields' => ['public'],
            'form' => ['public'],
            'parentForm' => ['private'],
            'values' => ['public'],
            'widget' => ['public'],
            'defaultValue' => ['public'],
            'group' => ['public'],
            'attr' => ['public'],
            'discriminator' => ['public'],
            'dynamicChoices' => ['public'],
        ];

        foreach ($expectedGroups as $propertyName => $groups) {
            $property = new \ReflectionProperty(SerializedFormField::class, $propertyName);
            $attributes = $property->getAttributes(Groups::class);

            $this->assertCount(1, $attributes, $propertyName);
            $this->assertSame($groups, $attributes[0]->getArguments()[0], $propertyName);
        }
    }

    public function testDefaultValueHasOpenApiPropertyAttribute(): void
    {
        $property = new \ReflectionProperty(SerializedFormField::class, 'defaultValue');
        $attributes = $property->getAttributes(Property::class);

        $this->assertCount(1, $attributes);
        $this->assertSame('string', $attributes[0]->getArguments()['type']);
    }

    public function testSetAndGetName(): void
    {
        $field = new SerializedFormField();
        $field->setName('username');

        $this->assertEquals('username', $field->getName());
    }

    public function testSetAndGetLabel(): void
    {
        $field = new SerializedFormField();
        $field->setLabel('Username');

        $this->assertEquals('Username', $field->getLabel());
    }

    public function testSetAndGetKey(): void
    {
        $field = new SerializedFormField();
        $field->setKey('form.username');

        $this->assertEquals('form.username', $field->getKey());
    }

    public function testSetAndGetType(): void
    {
        $field = new SerializedFormField();
        $field->setType('text');

        $this->assertEquals('text', $field->getType());
    }

    public function testSetAndGetFormat(): void
    {
        $field = new SerializedFormField();
        $field->setFormat('percent');

        $this->assertEquals('percent', $field->getFormat());
    }

    public function testIsRequired(): void
    {
        $field = new SerializedFormField();
        $field->setRequired(false);

        $this->assertFalse($field->isRequired());

        $field->setRequired(true);
        $this->assertTrue($field->isRequired());
    }

    public function testSetAndGetConditions(): void
    {
        $field = new SerializedFormField();
        $conditions = ['field1 == value1', 'field2 != value2'];
        $field->setConditions($conditions);

        $this->assertEquals($conditions, $field->getConditions());
    }

    public function testSetAndGetValidationGroups(): void
    {
        $field = new SerializedFormField();
        $groups = ['group1', 'group2'];
        $field->setValidationGroups($groups);

        $this->assertEquals($groups, $field->getValidationGroups());
    }

    public function testSetAndGetConditionedFields(): void
    {
        $field = new SerializedFormField();
        $conditionedFields = ['field1', 'field2'];
        $field->setConditionedFields($conditionedFields);

        $this->assertEquals($conditionedFields, $field->getConditionedFields());
    }

    public function testSetAndGetForm(): void
    {
        $field = new SerializedFormField();
        $form = new SerializedForm();

        $field->setForm($form);

        $this->assertSame($form, $field->getForm());
    }

    public function testSetAndGetParentForm(): void
    {
        $field = new SerializedFormField();
        $parentForm = new SerializedForm();

        $field->setParentForm($parentForm);

        $this->assertSame($parentForm, $field->getParentForm());
    }

    public function testSetAndGetValues(): void
    {
        $field = new SerializedFormField();
        $values = ['value1', 'value2'];
        $field->setValues($values);

        $this->assertEquals($values, $field->getValues());
    }

    public function testSetAndGetWidget(): void
    {
        $field = new SerializedFormField();
        $field->setWidget('select');

        $this->assertEquals('select', $field->getWidget());
    }

    public function testSetAndGetDefaultValue(): void
    {
        $field = new SerializedFormField();
        $field->setDefaultValue('default');

        $this->assertEquals('default', $field->getDefaultValue());
    }

    public function testSetAndGetGroup(): void
    {
        $field = new SerializedFormField();
        $field->setGroup('form.section.group');

        $this->assertEquals('form.section.group', $field->getGroup());
    }

    public function testSetAndGetAttr(): void
    {
        $field = new SerializedFormField();
        $attr = ['class' => 'form-control', 'placeholder' => 'Enter text'];
        $field->setAttr($attr);

        $this->assertEquals($attr, $field->getAttr());
    }

    public function testSetAndGetDiscriminator(): void
    {
        $field = new SerializedFormField();
        $field->setDiscriminator('type');

        $this->assertEquals('type', $field->getDiscriminator());
    }

    public function testSetAndGetDynamicChoices(): void
    {
        $field = new SerializedFormField();
        $choices = ['route' => '/api/choices', 'params' => ['key' => 'value']];
        $field->setDynamicChoices($choices);

        $this->assertEquals($choices, $field->getDynamicChoices());
    }

    public function testIsReferential(): void
    {
        $field = new SerializedFormField();

        $field->setName('user');
        $this->assertFalse($field->isReferential());

        $field->setName('refCivilite');
        $this->assertTrue($field->isReferential());

        $field->setName('refStatus');
        $this->assertTrue($field->isReferential());

        $field->setName('RefCivilite');
        $this->assertFalse($field->isReferential()); // Case sensitive - starts with uppercase
    }
}
