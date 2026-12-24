<?php

namespace EasyApiCore\Tests\Framework\Model;

use EasyApiCore\Model\EntityConfiguration;
use EasyApiCore\Model\EntityField;
use PHPUnit\Framework\TestCase;

class EntityConfigurationTest extends TestCase
{
    public function testInitialState(): void
    {
        $config = new EntityConfiguration();

        $this->assertNull($config->getEntityType());
        $this->assertNull($config->getSchema());
        $this->assertNull($config->getTableName());
        $this->assertFalse($config->isMappedSuperclass());
        $this->assertNull($config->getEntityName());
        $this->assertNull($config->getEntityFileClassPath());
        $this->assertNull($config->getNamespace());
        $this->assertNull($config->getRepositoryClass());
        $this->assertEmpty($config->getFields());
    }

    public function testSetAndGetEntityType(): void
    {
        $config = new EntityConfiguration();
        $config->setEntityType('TestEntity');

        $this->assertEquals('TestEntity', $config->getEntityType());
    }

    public function testSetAndGetEntityName(): void
    {
        $config = new EntityConfiguration();
        $config->setEntityName('User');

        $this->assertEquals('User', $config->getEntityName());
    }

    public function testToString(): void
    {
        $config = new EntityConfiguration();
        $config->setEntityName('User');

        $this->assertEquals('User', (string) $config);
    }



    public function testSetAndGetSchema(): void
    {
        $config = new EntityConfiguration();
        $config->setSchema('public');

        $this->assertEquals('public', $config->getSchema());
    }

    public function testSetAndGetTableName(): void
    {
        $config = new EntityConfiguration();
        $config->setTableName('users');

        $this->assertEquals('users', $config->getTableName());
    }

    public function testMappedSuperclass(): void
    {
        $config = new EntityConfiguration();
        
        $this->assertFalse($config->isMappedSuperclass());
        
        $config->setMappedSuperclass(true);
        $this->assertTrue($config->isMappedSuperclass());
    }

    public function testSetAndGetNamespace(): void
    {
        $config = new EntityConfiguration();
        $config->setNamespace('App\\Entity');

        $this->assertEquals('App\\Entity', $config->getNamespace());
    }

    public function testGetBundleName(): void
    {
        $config = new EntityConfiguration();
        $config->setNamespace('App\\Entity\\User');

        $this->assertEquals('App', $config->getBundleName());
    }

    public function testGetContextName(): void
    {
        $config = new EntityConfiguration();
        $config->setNamespace('App\\Entity\\User');

        // The actual implementation skips the bundle name (first part) and returns the rest
        // With namespace "App\\Entity\\User", it splits by \\ and removes first element (App)
        // Then joins the rest, which gives "Entity\\User"
        // But the method implementation actually does: unset($tab[0], $tab[1]); which removes both App and Entity
        // Leaving only User
        $this->assertEquals('User', $config->getContextName());
    }

    public function testGetContextNameForPath(): void
    {
        $config = new EntityConfiguration();
        $config->setNamespace('App\\Entity\\User');

        $this->assertEquals('User', $config->getContextNameForPath());
    }

    public function testSetAndGetEntityFileClassPath(): void
    {
        $config = new EntityConfiguration();
        $config->setEntityFileClassPath('/path/to/Entity/User.php');

        $this->assertEquals('/path/to/Entity/User.php', $config->getEntityFileClassPath());
    }

    public function testGetEntityFileClassName(): void
    {
        $config = new EntityConfiguration();
        $config->setEntityName('User');

        $this->assertEquals('User.php', $config->getEntityFileClassName());
    }



    public function testGetEntityFileClassDirectory(): void
    {
        $config = new EntityConfiguration();
        $config->setEntityFileClassPath('/path/to/Entity/User.php');
        $config->setEntityName('User');

        $this->assertEquals('/path/to/Entity/', $config->getEntityFileClassDirectory());
    }

    public function testAddAndGetFields(): void
    {
        $config = new EntityConfiguration();
        
        $field1 = new EntityField();
        $field1->setName('id');
        
        $field2 = new EntityField();
        $field2->setName('name');

        $config->addField($field1);
        $config->addField($field2);

        $fields = $config->getFields();
        $this->assertCount(2, $fields);
        $this->assertInstanceOf(EntityField::class, $fields[0]);
    }

    public function testGetFullName(): void
    {
        $config = new EntityConfiguration();
        $config->setNamespace('App\\Entity');
        $config->setEntityName('User');

        $this->assertEquals('App\\Entity\\User', $config->getFullName());
    }

    public function testIsReferential(): void
    {
        $config = new EntityConfiguration();
        
        $config->setEntityName('User');
        $this->assertFalse($config->isReferential());

        $config->setEntityName('RefCivilite');
        $this->assertTrue($config->isReferential());

        $config->setEntityName('RefStatus');
        $this->assertTrue($config->isReferential());
    }

    public function testIsTimestampable(): void
    {
        $config = new EntityConfiguration();
        
        $this->assertFalse($config->isTimestampable());
        
        $config->setIsTimestampable(true);
        $this->assertTrue($config->isTimestampable());
    }

    public function testIsTimestampableAllowsNull(): void
    {
        $property = new \ReflectionProperty(EntityConfiguration::class, 'isTimestampable');
        $type = $property->getType();

        $this->assertInstanceOf(\ReflectionNamedType::class, $type);
        $this->assertSame('bool', $type->getName());
        $this->assertTrue($type->allowsNull());

        $config = new EntityConfiguration();
        $config->setIsTimestampable(null);

        $this->assertNull($config->isTimestampable());
    }

    public function testSetAndGetRepositoryClass(): void
    {
        $config = new EntityConfiguration();
        $config->setRepositoryClass('App\\Repository\\UserRepository');

        $this->assertEquals('App\\Repository\\UserRepository', $config->getRepositoryClass());
    }

    public function testSetAndGetInheritanceType(): void
    {
        $config = new EntityConfiguration();
        $config->setInheritanceType('SINGLE_TABLE');

        $this->assertEquals('SINGLE_TABLE', $config->getInheritanceType());
    }

    public function testSetAndGetParentEntity(): void
    {
        $config = new EntityConfiguration();
        $parent = new EntityConfiguration();
        
        $config->setParentEntity($parent);
        
        $this->assertSame($parent, $config->getParentEntity());
    }

    public function testIsParentEntity(): void
    {
        $config = new EntityConfiguration();
        
        $this->assertFalse($config->isParentEntity());
        
        $config->setIsParentEntity(true);
        $this->assertTrue($config->isParentEntity());
    }

    public function testGetIdFields(): void
    {
        $config = new EntityConfiguration();
        
        $field1 = new EntityField();
        $field1->setName('id');
        $field1->setIsPrimary(true);
        
        $field2 = new EntityField();
        $field2->setName('name');
        $field2->setIsPrimary(false);

        $config->addField($field1);
        $config->addField($field2);

        $idFields = $config->getIdFields();
        $this->assertCount(1, $idFields);
        $this->assertEquals('id', $idFields[0]->getName());
    }

    public function testGetNativeFieldsNames(): void
    {
        $config = new EntityConfiguration();
        
        $field1 = new EntityField();
        $field1->setName('id');
        $field1->setIsPrimary(true);
        $field1->setIsNativeType(true);
        
        $field2 = new EntityField();
        $field2->setName('name');
        $field2->setIsNativeType(true);

        $config->addField($field1);
        $config->addField($field2);

        $fieldNames = $config->getNativeFieldsNames();
        $this->assertEquals(['id', 'name'], $fieldNames);

        $fieldNamesWithoutId = $config->getNativeFieldsNames(false);
        $this->assertEquals(['name'], $fieldNamesWithoutId);
    }

    public function testGetEntityNameFromNamespace(): void
    {
        $this->assertEquals(
            'User',
            EntityConfiguration::getEntityNameFromNamespace('App\\Entity\\User')
        );

        $this->assertEquals(
            'Product',
            EntityConfiguration::getEntityNameFromNamespace('App\\Entity\\Product')
        );
    }

    public function testGetField(): void
    {
        $config = new EntityConfiguration();
        
        $field = new EntityField();
        $field->setName('name');
        
        $config->addField($field);

        $retrievedField = $config->getField('name');
        $this->assertSame($field, $retrievedField);

        $this->assertNull($config->getField('nonexistent'));
    }

    public function testHasField(): void
    {
        $config = new EntityConfiguration();
        
        $field = new EntityField();
        $field->setName('name');
        $field->setType('string');
        $field->setIsPrimary(true);
        
        $config->addField($field);

        $this->assertTrue($config->hasField('name'));
        $this->assertTrue($config->hasField('name', 'string'));
        $this->assertTrue($config->hasField('name', null, true));
        $this->assertFalse($config->hasField('nonexistent'));
        $this->assertFalse($config->hasField('name', 'integer'));
    }

    public function testRemoveField(): void
    {
        $config = new EntityConfiguration();
        
        $field = new EntityField();
        $field->setName('name');
        
        $config->addField($field);
        $this->assertCount(1, $config->getFields());

        $config->removeField('name');
        $this->assertCount(0, $config->getFields());
    }

    public function testRemoveNonExistentFieldThrowsException(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Unknow fieldname nonexistent to remove in configuration');

        $config = new EntityConfiguration();
        $config->removeField('nonexistent');
    }

    public function testHasUuid(): void
    {
        $config = new EntityConfiguration();
        
        $field1 = new EntityField();
        $field1->setName('id');
        $field1->setType('integer');
        
        $config->addField($field1);
        $this->assertFalse($config->hasUuid());

        $field2 = new EntityField();
        $field2->setName('uuid');
        $field2->setType('uuid');
        
        $config->addField($field2);
        $this->assertTrue($config->hasUuid());
    }

    public function testGetRequiredFields(): void
    {
        $config = new EntityConfiguration();
        
        $field1 = new EntityField();
        $field1->setName('id');
        $field1->setIsRequired(true);
        
        $field2 = new EntityField();
        $field2->setName('name');
        $field2->setIsRequired(false);

        $config->addField($field1);
        $config->addField($field2);

        $requiredFields = $config->getRequiredFields();
        $this->assertCount(1, $requiredFields);
        $this->assertEquals('id', $requiredFields[0]->getName());
    }
}
