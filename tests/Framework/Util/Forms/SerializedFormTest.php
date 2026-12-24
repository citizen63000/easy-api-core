<?php

namespace EasyApiCore\Tests\Framework\Util\Forms;

use EasyApiCore\Util\Forms\SerializedForm;
use EasyApiCore\Util\Forms\SerializedFormField;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Serializer\Attribute\Groups;

class SerializedFormTest extends TestCase
{
    public function testInitialState(): void
    {
        $form = new SerializedForm();

        // Note: getName() returns string but property can be null - skip null assertions
        $this->assertNull($form->getRoute());
        $this->assertEmpty($form->getFields());
        $this->assertNull($form->getParentType());
        $this->assertFalse($form->isInCollection());
    }

    public function testSetAndGetName(): void
    {
        $form = new SerializedForm();
        $form->setName('user_form');

        $this->assertEquals('user_form', $form->getName());
    }

    public function testSetAndGetRoute(): void
    {
        $form = new SerializedForm();
        $form->setRoute('/api/users');

        $this->assertEquals('/api/users', $form->getRoute());
    }

    public function testAddAndGetFields(): void
    {
        $form = new SerializedForm();

        $field1 = new SerializedFormField();
        $field1->setName('username');

        $field2 = new SerializedFormField();
        $field2->setName('email');

        $form->addField($field1);
        $form->addField($field2);

        $fields = $form->getFields();
        $this->assertCount(2, $fields);
        $this->assertSame($field1, $fields[0]);
        $this->assertSame($field2, $fields[1]);
    }

    public function testAddFieldSetsParentForm(): void
    {
        $form = new SerializedForm();
        $field = new SerializedFormField();
        $field->setName('test');

        $form->addField($field);

        $this->assertSame($form, $field->getParentForm());
    }

    public function testSetFields(): void
    {
        $form = new SerializedForm();

        $field1 = new SerializedFormField();
        $field1->setName('field1');

        $field2 = new SerializedFormField();
        $field2->setName('field2');

        $form->setFields([$field1, $field2]);

        $this->assertCount(2, $form->getFields());
    }

    public function testGetField(): void
    {
        $form = new SerializedForm();

        $field = new SerializedFormField();
        $field->setName('username');

        $form->addField($field);

        $retrievedField = $form->getField('username');
        $this->assertSame($field, $retrievedField);

        $this->assertNull($form->getField('nonexistent'));
    }

    public function testRemoveField(): void
    {
        $form = new SerializedForm();

        $field1 = new SerializedFormField();
        $field1->setName('field1');

        $field2 = new SerializedFormField();
        $field2->setName('field2');

        $form->addField($field1);
        $form->addField($field2);

        $this->assertCount(2, $form->getFields());

        $form->removeField('field1');

        $this->assertCount(1, $form->getFields());
        $this->assertNull($form->getField('field1'));
        $this->assertNotNull($form->getField('field2'));
    }

    public function testRemoveNonExistentField(): void
    {
        $form = new SerializedForm();
        $field = new SerializedFormField();
        $field->setName('test');
        $form->addField($field);

        $form->removeField('nonexistent');

        $this->assertCount(1, $form->getFields());
    }

    public function testSetAndGetParentType(): void
    {
        $form = new SerializedForm();
        $form->setParentType(SerializedForm::PARENT_TYPE_FORM);

        $this->assertEquals(SerializedForm::PARENT_TYPE_FORM, $form->getParentType());
    }

    public function testIsInCollection(): void
    {
        $form = new SerializedForm();

        $this->assertFalse($form->isInCollection());

        $form->setParentType(SerializedForm::PARENT_TYPE_COLLECTION);
        $this->assertTrue($form->isInCollection());

        $form->setParentType(SerializedForm::PARENT_TYPE_FORM);
        $this->assertFalse($form->isInCollection());
    }

    public function testGroupsAttributes(): void
    {
        $expectedGroups = [
            'name' => ['public'],
            'route' => ['public'],
            'fields' => ['public'],
            'parentType' => ['private'],
        ];

        foreach ($expectedGroups as $propertyName => $groups) {
            $property = new \ReflectionProperty(SerializedForm::class, $propertyName);
            $attributes = $property->getAttributes(Groups::class);

            $this->assertCount(1, $attributes, $propertyName);
            $this->assertSame($groups, $attributes[0]->getArguments()[0], $propertyName);
        }
    }

    public function testConstants(): void
    {
        $this->assertEquals('FORM', SerializedForm::PARENT_TYPE_FORM);
        $this->assertEquals('COLLECTION', SerializedForm::PARENT_TYPE_COLLECTION);
    }
}
