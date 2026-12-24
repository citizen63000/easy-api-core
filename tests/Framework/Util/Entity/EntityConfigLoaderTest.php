<?php

namespace EasyApiCore\Tests\Framework\Util\Entity;

use EasyApiCore\Model\EntityConfiguration;
use EasyApiCore\Util\Entity\EntityConfigLoader;
use PHPUnit\Framework\TestCase;

class EntityConfigLoaderTest extends TestCase
{
    public function testGetShortEntityType(): void
    {
        $this->assertEquals(
            'User',
            EntityConfigLoader::getShortEntityType('App\\Entity\\User')
        );

        $this->assertEquals(
            'Product',
            EntityConfigLoader::getShortEntityType('App\\Entity\\Product')
        );

        $this->assertEquals(
            'User',
            EntityConfigLoader::getShortEntityType('User')
        );
    }

    public function testIsNativeType(): void
    {
        $reflection = new \ReflectionClass(EntityConfigLoader::class);
        $method = $reflection->getMethod('isNativeType');
        $method->setAccessible(true);

        $this->assertTrue($method->invoke(null, 'string'));
        $this->assertTrue($method->invoke(null, 'integer'));
        $this->assertTrue($method->invoke(null, 'int'));
        $this->assertTrue($method->invoke(null, 'float'));
        $this->assertTrue($method->invoke(null, 'bool'));
        $this->assertTrue($method->invoke(null, 'DateTime'));
        // Note: 'datetime' (lowercase) doesn't match the pattern 'DateTime[<>-a-zA-Z]*'
        $this->assertFalse($method->invoke(null, 'datetime'));

        $this->assertFalse($method->invoke(null, 'User'));
        $this->assertFalse($method->invoke(null, 'ArrayCollection'));
        $this->assertFalse($method->invoke(null, 'CustomType'));
    }

    public function testGetNamespace(): void
    {
        $reflection = new \ReflectionClass(EntityConfigLoader::class);
        $method = $reflection->getMethod('getNamespace');
        $method->setAccessible(true);

        $this->assertEquals(
            'App\\Entity',
            $method->invoke(null, 'App\\Entity\\User')
        );

        $this->assertEquals(
            'App\\Entity\\Admin',
            $method->invoke(null, 'App\\Entity\\Admin\\User')
        );
    }

    public function testFindConfigEntityFileInBundleReturnsNullForNonExistentFile(): void
    {
        $result = EntityConfigLoader::findConfigEntityFileInBundle('NonExistentEntity', 'test');

        $this->assertNull($result);
    }

    public function testFindFileReturnsNullForNonExistentDirectory(): void
    {
        $reflection = new \ReflectionClass(EntityConfigLoader::class);
        $method = $reflection->getMethod('findFile');
        $method->setAccessible(true);

        $result = $method->invoke(null, '/non/existent/dir', '/\.php$/');

        $this->assertNull($result);
    }

    public function testPropertyTypes(): void
    {
        $expectedTypes = [
            'config' => [EntityConfiguration::class, true],
            'possibleNativeTypes' => ['array', false],
        ];

        foreach ($expectedTypes as $propertyName => [$typeName, $allowsNull]) {
            $property = new \ReflectionProperty(EntityConfigLoader::class, $propertyName);
            $type = $property->getType();

            $this->assertInstanceOf(\ReflectionNamedType::class, $type, $propertyName);
            $this->assertSame($typeName, $type->getName(), $propertyName);
            $this->assertSame($allowsNull, $type->allowsNull(), $propertyName);
        }
    }

    public function testGetConfigReturnsNullByDefault(): void
    {
        $method = new \ReflectionMethod(EntityConfigLoader::class, 'getConfig');
        $type = $method->getReturnType();

        $this->assertInstanceOf(\ReflectionNamedType::class, $type);
        $this->assertSame(EntityConfiguration::class, $type->getName());
        $this->assertTrue($type->allowsNull());

        $loader = new EntityConfigLoader();

        $this->assertNull($loader->getConfig());
    }

    public function testPossibleNativeTypesContainsExpectedValues(): void
    {
        $reflection = new \ReflectionClass(EntityConfigLoader::class);
        $property = $reflection->getProperty('possibleNativeTypes');
        $property->setAccessible(true);

        $types = $property->getValue();

        $this->assertContains('string', $types);
        $this->assertContains('integer', $types);
        $this->assertContains('int', $types);
        $this->assertContains('float', $types);
        $this->assertContains('bool', $types);
    }

    public function testCreateEntityConfigFromAnnotationsWithNullFilepath(): void
    {
        // This method requires a valid class and may call exit() on failure
        // Skip this test as it would terminate test execution
        $this->markTestSkipped('Method may call exit() which terminates test execution');
    }

    public function testCreateEntityConfigFromEntityFullNameThrowsOnInvalidClass(): void
    {
        // The method has an exit() call on invalid class, which is problematic for testing
        $this->markTestSkipped('Method contains exit() call which terminates test execution');
    }
}
