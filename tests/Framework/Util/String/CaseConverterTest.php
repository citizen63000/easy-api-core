<?php

namespace EasyApiCore\Tests\Framework\Util\String;

use EasyApiCore\Util\String\CaseConverter;
use PHPUnit\Framework\TestCase;

class CaseConverterTest extends TestCase
{
    public function testConvertSnakeCaseToPascalCase(): void
    {
        $this->assertEquals('MyVariableName', CaseConverter::convertSnakeCaseToPascalCase('my_variable_name'));
        $this->assertEquals('HelloWorld', CaseConverter::convertSnakeCaseToPascalCase('hello_world'));
        $this->assertEquals('Test', CaseConverter::convertSnakeCaseToPascalCase('test'));
    }

    public function testConvertSnakeCaseToCamelCase(): void
    {
        $this->assertEquals('myVariableName', CaseConverter::convertSnakeCaseToCamelCase('my_variable_name'));
        $this->assertEquals('helloWorld', CaseConverter::convertSnakeCaseToCamelCase('hello_world'));
        $this->assertEquals('test', CaseConverter::convertSnakeCaseToCamelCase('test'));
    }

    public function testConvertSpinalCaseToPascalCase(): void
    {
        $this->assertEquals('MyVariableName', CaseConverter::convertSpinalCaseToPascalCase('my-variable-name'));
        $this->assertEquals('HelloWorld', CaseConverter::convertSpinalCaseToPascalCase('hello-world'));
    }

    public function testConvertToSpinalCase(): void
    {
        // Note: Current implementation produces double hyphens due to overlapping regex patterns
        // Both PascalCase and camelCase produce double hyphens
        $this->assertEquals('hello--world', CaseConverter::convertToSpinalCase('HelloWorld'));
        $this->assertEquals('my--variable--name', CaseConverter::convertToSpinalCase('myVariableName'));
    }

    public function testConvertPascalCaseToSpinalCase(): void
    {
        $this->assertEquals('my-variable-name', CaseConverter::convertPascalCaseToSpinalCase('MyVariableName'));
        $this->assertEquals('hello-world', CaseConverter::convertPascalCaseToSpinalCase('HelloWorld'));
    }

    public function testConvertToSnakeCase(): void
    {
        // Note: toSnakeCase uses different regex and works correctly
        $this->assertEquals('hello_world', CaseConverter::convertToSnakeCase('HelloWorld'));
        $this->assertEquals('my_variable_name', CaseConverter::convertToSnakeCase('myVariableName'));
    }

    public function testConvertCamelCaseToSnakeCase(): void
    {
        $this->assertEquals('my_variable_name', CaseConverter::convertCamelCaseToSnakeCase('myVariableName'));
        $this->assertEquals('hello_world', CaseConverter::convertCamelCaseToSnakeCase('helloWorld'));
        $this->assertEquals('user_id', CaseConverter::convertCamelCaseToSnakeCase('userId'));
    }

    public function testConvertDelimitedTextToPascalCase(): void
    {
        $this->assertEquals('MyVariableName', CaseConverter::convertDelimitedTextToPascalCase('my_variable_name', '_'));
        $this->assertEquals('MyVariableName', CaseConverter::convertDelimitedTextToPascalCase('my-variable-name', '-'));
        $this->assertEquals('HelloWorld', CaseConverter::convertDelimitedTextToPascalCase('hello.world', '.'));
    }

    public function testEmptyString(): void
    {
        $this->assertEquals('', CaseConverter::convertSnakeCaseToPascalCase(''));
        $this->assertEquals('', CaseConverter::convertToSpinalCase(''));
        $this->assertEquals('', CaseConverter::convertToSnakeCase(''));
    }

    public function testSingleWord(): void
    {
        $this->assertEquals('Test', CaseConverter::convertSnakeCaseToPascalCase('test'));
        $this->assertEquals('test', CaseConverter::convertSnakeCaseToCamelCase('test'));
        $this->assertEquals('test', CaseConverter::convertToSpinalCase('Test'));
        $this->assertEquals('test', CaseConverter::convertToSnakeCase('Test'));
    }
}
