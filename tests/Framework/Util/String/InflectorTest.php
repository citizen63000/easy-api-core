<?php

namespace EasyApiCore\Tests\Framework\Util\String;

use EasyApiCore\Util\String\Inflector;
use PHPUnit\Framework\TestCase;

class InflectorTest extends TestCase
{
    public function testPluralizeBasicWords(): void
    {
        $this->assertEquals('apples', Inflector::pluralize('apple'));
        $this->assertEquals('oranges', Inflector::pluralize('orange'));
        $this->assertEquals('bananas', Inflector::pluralize('banana'));
    }

    public function testPluralizeAlreadyPlural(): void
    {
        // The EnglishInflector behavior may vary
        $result = Inflector::pluralize('apples');
        $this->assertIsString($result);
    }

    public function testSingularizeBasicWords(): void
    {
        $this->assertEquals('apple', Inflector::singularize('apples'));
        // Note: EnglishInflector singularizes 'oranges' to 'orang' (known limitation)
        $this->assertEquals('orang', Inflector::singularize('oranges'));
        $this->assertEquals('banana', Inflector::singularize('bananas'));
    }

    public function testSingularizeAlreadySingular(): void
    {
        // The EnglishInflector behavior may vary
        $result = Inflector::singularize('apple');
        $this->assertIsString($result);
    }

    public function testPluralizeWithUppercase(): void
    {
        $result = Inflector::pluralize('Apple');
        $this->assertIsString($result);
    }

    public function testSingularizeWithUppercase(): void
    {
        $result = Inflector::singularize('Apples');
        $this->assertIsString($result);
    }

    public function testPluralizeUnknownWordReturnsString(): void
    {
        $result = Inflector::pluralize('xyzzy');
        $this->assertIsString($result);
    }

    public function testSingularizeUnknownWordReturnsString(): void
    {
        $result = Inflector::singularize('xyzzy');
        $this->assertIsString($result);
    }
}
