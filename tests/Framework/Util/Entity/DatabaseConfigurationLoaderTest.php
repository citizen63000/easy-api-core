<?php

namespace EasyApiCore\Tests\Framework\Util\Entity;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Result;
use Doctrine\ORM\EntityManager;
use EasyApiCore\Util\Entity\DatabaseConfigurationLoader;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;

class DatabaseConfigurationLoaderTest extends TestCase
{
    private EntityManager&MockObject $entityManager;
    private Connection&MockObject $connection;
    private DatabaseConfigurationLoader $loader;

    protected function setUp(): void
    {
        $this->connection = $this->createMock(Connection::class);
        $this->entityManager = $this->createMock(EntityManager::class);
        $this->entityManager->method('getConnection')->willReturn($this->connection);

        $this->loader = new DatabaseConfigurationLoader($this->entityManager);
    }

    public function testConstructor(): void
    {
        $this->assertInstanceOf(DatabaseConfigurationLoader::class, $this->loader);
    }

    public function testLoadReturnsArrayWithExpectedKeys(): void
    {
        $columnsResult = $this->createMock(Result::class);
        $columnsResult->method('fetchAllAssociative')->willReturn([
            ['Field' => 'id', 'Type' => 'int', 'Null' => 'NO', 'Key' => 'PRI', 'Default' => null, 'Extra' => 'auto_increment'],
        ]);

        $indexesResult = $this->createMock(Result::class);
        $indexesResult->method('fetchAllAssociative')->willReturn([]);

        $relationsResult = $this->createMock(Result::class);
        $relationsResult->method('fetchAllAssociative')->willReturn([]);

        $this->connection->expects($this->exactly(3))
            ->method('executeQuery')
            ->willReturnOnConsecutiveCalls($columnsResult, $indexesResult, $relationsResult);

        $result = $this->loader->load('users');

        $this->assertIsArray($result);
        $this->assertArrayHasKey('columns', $result);
        $this->assertArrayHasKey('indexes', $result);
        $this->assertArrayHasKey('relations', $result);
    }

    public function testLoadWithSchema(): void
    {
        $columnsResult = $this->createMock(Result::class);
        $columnsResult->method('fetchAllAssociative')->willReturn([]);

        $indexesResult = $this->createMock(Result::class);
        $indexesResult->method('fetchAllAssociative')->willReturn([]);

        $relationsResult = $this->createMock(Result::class);
        $relationsResult->method('fetchAllAssociative')->willReturn([]);

        $this->connection->expects($this->exactly(3))
            ->method('executeQuery')
            ->willReturnOnConsecutiveCalls($columnsResult, $indexesResult, $relationsResult);

        $result = $this->loader->load('users', 'public');

        $this->assertIsArray($result);
        $this->assertArrayHasKey('columns', $result);
    }

    public function testLoadColumnsBuildsCorrectQuery(): void
    {
        $result = $this->createMock(Result::class);
        $result->method('fetchAllAssociative')->willReturn([]);

        $this->connection->expects($this->once())
            ->method('executeQuery')
            ->with($this->stringContains('DESCRIBE `users`'))
            ->willReturn($result);

        $reflection = new \ReflectionClass($this->loader);
        $method = $reflection->getMethod('loadColumns');
        $method->setAccessible(true);

        $method->invoke($this->loader, 'users');
    }

    public function testLoadColumnsWithSchemaBuildsCorrectQuery(): void
    {
        $result = $this->createMock(Result::class);
        $result->method('fetchAllAssociative')->willReturn([]);

        $this->connection->expects($this->once())
            ->method('executeQuery')
            ->with($this->stringContains('DESCRIBE `public`.`users`'))
            ->willReturn($result);

        $reflection = new \ReflectionClass($this->loader);
        $method = $reflection->getMethod('loadColumns');
        $method->setAccessible(true);

        $method->invoke($this->loader, 'users', 'public');
    }

    public function testLoadIndexesBuildsCorrectQuery(): void
    {
        $result = $this->createMock(Result::class);
        $result->method('fetchAllAssociative')->willReturn([]);

        $this->connection->expects($this->once())
            ->method('executeQuery')
            ->with($this->stringContains('SHOW INDEX FROM `users`'))
            ->willReturn($result);

        $reflection = new \ReflectionClass($this->loader);
        $method = $reflection->getMethod('loadIndexes');
        $method->setAccessible(true);

        $method->invoke($this->loader, 'users');
    }

    public function testLoadRelationsBuildsCorrectQuery(): void
    {
        $result = $this->createMock(Result::class);
        $result->method('fetchAllAssociative')->willReturn([]);

        $this->connection->expects($this->once())
            ->method('executeQuery')
            ->with($this->stringContains('INFORMATION_SCHEMA.KEY_COLUMN_USAGE'))
            ->willReturn($result);

        $reflection = new \ReflectionClass($this->loader);
        $method = $reflection->getMethod('loadRelations');
        $method->setAccessible(true);

        $method->invoke($this->loader, 'users');
    }

    public function testLoadRelationsWithSchemaBuildsCorrectQuery(): void
    {
        $result = $this->createMock(Result::class);
        $result->method('fetchAllAssociative')->willReturn([]);

        $this->connection->expects($this->once())
            ->method('executeQuery')
            ->with($this->logicalAnd(
                $this->stringContains('INFORMATION_SCHEMA.KEY_COLUMN_USAGE'),
                $this->stringContains("REFERENCED_TABLE_SCHEMA = 'public'")
            ))
            ->willReturn($result);

        $reflection = new \ReflectionClass($this->loader);
        $method = $reflection->getMethod('loadRelations');
        $method->setAccessible(true);

        $method->invoke($this->loader, 'users', 'public');
    }
}
