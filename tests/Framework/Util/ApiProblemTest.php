<?php

namespace EasyApiCore\Tests\Framework\Util;

use EasyApiCore\Util\ApiProblem;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;

class ApiProblemTest extends TestCase
{
    public function testPropertyTypes(): void
    {
        $expectedTypes = [
            'statusCode' => ['int', false],
            'errors' => ['array', false],
            'extraData' => ['array', false],
        ];

        foreach ($expectedTypes as $propertyName => [$typeName, $allowsNull]) {
            $property = new \ReflectionProperty(ApiProblem::class, $propertyName);
            $type = $property->getType();

            $this->assertInstanceOf(\ReflectionNamedType::class, $type, $propertyName);
            $this->assertSame($typeName, $type->getName(), $propertyName);
            $this->assertSame($allowsNull, $type->allowsNull(), $propertyName);
        }
    }

    public function testGetterReturnTypes(): void
    {
        $expectedTypes = [
            'getStatusCode' => ['int', false],
            'getErrors' => ['array', false],
        ];

        foreach ($expectedTypes as $methodName => [$typeName, $allowsNull]) {
            $method = new \ReflectionMethod(ApiProblem::class, $methodName);
            $type = $method->getReturnType();

            $this->assertInstanceOf(\ReflectionNamedType::class, $type, $methodName);
            $this->assertSame($typeName, $type->getName(), $methodName);
            $this->assertSame($allowsNull, $type->allowsNull(), $methodName);
        }
    }

    public function testConstructorWithStringError(): void
    {
        $apiProblem = new ApiProblem(Response::HTTP_BAD_REQUEST, ApiProblem::UNEXPECTED_ERROR);

        $this->assertEquals(Response::HTTP_BAD_REQUEST, $apiProblem->getStatusCode());
        $this->assertEquals([ApiProblem::PREFIX.ApiProblem::UNEXPECTED_ERROR], $apiProblem->getErrors());
    }

    public function testConstructorWithArrayErrors(): void
    {
        $errors = [ApiProblem::UNEXPECTED_ERROR, ApiProblem::INVALID_FORMAT];
        $apiProblem = new ApiProblem(Response::HTTP_BAD_REQUEST, $errors);

        $this->assertEquals(Response::HTTP_BAD_REQUEST, $apiProblem->getStatusCode());
        $this->assertEquals(
            [ApiProblem::PREFIX.ApiProblem::UNEXPECTED_ERROR, ApiProblem::PREFIX.ApiProblem::INVALID_FORMAT],
            $apiProblem->getErrors()
        );
    }

    public function testConstructorWithoutPrefix(): void
    {
        $apiProblem = new ApiProblem(Response::HTTP_BAD_REQUEST, ApiProblem::UNEXPECTED_ERROR, false);

        $this->assertEquals(Response::HTTP_BAD_REQUEST, $apiProblem->getStatusCode());
        $this->assertEquals([ApiProblem::UNEXPECTED_ERROR], $apiProblem->getErrors());
    }

    public function testToArray(): void
    {
        $apiProblem = new ApiProblem(Response::HTTP_BAD_REQUEST, ApiProblem::UNEXPECTED_ERROR);
        $apiProblem->set('custom_data', 'test_value');

        $array = $apiProblem->toArray();

        $this->assertArrayHasKey('errors', $array);
        $this->assertArrayHasKey('custom_data', $array);
        $this->assertEquals('test_value', $array['custom_data']);
        $this->assertEquals([ApiProblem::PREFIX.ApiProblem::UNEXPECTED_ERROR], $array['errors']);
    }

    public function testSetExtraData(): void
    {
        $apiProblem = new ApiProblem(Response::HTTP_BAD_REQUEST, ApiProblem::UNEXPECTED_ERROR);
        $apiProblem->set('key1', 'value1');
        $apiProblem->set('key2', ['nested' => 'value']);

        $this->assertEquals('value1', $apiProblem->toArray()['key1']);
        $this->assertEquals(['nested' => 'value'], $apiProblem->toArray()['key2']);
    }

    public function testNormalizeClassName(): void
    {
        $this->assertEquals(
            'one.two.three_four',
            ApiProblem::normalizeClassName('One\\Two\\ThreeFour')
        );

        $this->assertEquals(
            'app.entity.user',
            ApiProblem::normalizeClassName('App\\Entity\\User')
        );

        // Note: The actual implementation converts backslashes to underscores first
        $this->assertEquals(
            'api_platform.core',
            ApiProblem::normalizeClassName('APIPlatform\\Core')
        );
    }

    public function testErrorNormalizationForBadRequest(): void
    {
        $message = 'Invalid JSON message received';
        $apiProblem = new ApiProblem(Response::HTTP_BAD_REQUEST, $message);

        $errors = $apiProblem->getErrors();
        $this->assertCount(1, $errors);
        $this->assertEquals(ApiProblem::PREFIX.ApiProblem::INVALID_FORMAT, $errors[0]);
    }

    public function testErrorNormalizationForUnauthorized(): void
    {
        $message = 'A Token was not found in the TokenStorage';
        $apiProblem = new ApiProblem(Response::HTTP_UNAUTHORIZED, $message);

        $errors = $apiProblem->getErrors();
        $this->assertCount(1, $errors);
        $this->assertEquals(ApiProblem::PREFIX.ApiProblem::JWT_NOT_FOUND, $errors[0]);
    }

    public function testErrorNormalizationForForbidden(): void
    {
        $message = 'Access Denied.';
        $apiProblem = new ApiProblem(Response::HTTP_FORBIDDEN, $message);

        $errors = $apiProblem->getErrors();
        $this->assertCount(1, $errors);
        $this->assertEquals(ApiProblem::PREFIX.ApiProblem::RESTRICTED_ACCESS, $errors[0]);
    }

    public function testErrorNormalizationForNotFound(): void
    {
        $message = 'App\\Entity\\User object not found by id 123';
        $apiProblem = new ApiProblem(Response::HTTP_NOT_FOUND, $message);

        $errors = $apiProblem->getErrors();
        $this->assertCount(1, $errors);
        $this->assertStringContainsString('user.not_found', $errors[0]);
    }

    public function testErrorNormalizationForRouteNotFound(): void
    {
        $message = 'No route found for "GET /api/unknown"';
        $apiProblem = new ApiProblem(Response::HTTP_NOT_FOUND, $message);

        $errors = $apiProblem->getErrors();
        $this->assertCount(1, $errors);
        $this->assertEquals(ApiProblem::PREFIX.ApiProblem::ROUTE_NOT_FOUND, $errors[0]);
    }

    public function testMultipleErrors(): void
    {
        $errors = [
            ApiProblem::UNEXPECTED_ERROR,
            ApiProblem::INVALID_FORMAT,
            ApiProblem::ENTITY_NOT_FOUND
        ];
        $apiProblem = new ApiProblem(Response::HTTP_BAD_REQUEST, $errors);

        $this->assertCount(3, $apiProblem->getErrors());
    }

    public function testGetStatusCode(): void
    {
        $apiProblem = new ApiProblem(Response::HTTP_INTERNAL_SERVER_ERROR, ApiProblem::UNEXPECTED_ERROR);
        $this->assertEquals(Response::HTTP_INTERNAL_SERVER_ERROR, $apiProblem->getStatusCode());
    }

    public function testConstantsAreDefined(): void
    {
        $this->assertEquals('core.error.', ApiProblem::PREFIX);
        $this->assertEquals('something.went.wrong', ApiProblem::UNEXPECTED_ERROR);
        $this->assertEquals('invalid.format.message', ApiProblem::INVALID_FORMAT);
        $this->assertEquals('route.not_found', ApiProblem::ROUTE_NOT_FOUND);
        $this->assertEquals('forbidden', ApiProblem::FORBIDDEN);
    }
}
