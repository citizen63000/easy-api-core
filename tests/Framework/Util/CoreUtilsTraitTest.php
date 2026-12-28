<?php

namespace EasyApiCore\Tests\Framework\Util;

use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Persistence\ObjectRepository;
use EasyApiCore\Util\CoreUtilsTrait;
use EasyApiCore\Util\DoctrineTrait;
use EasyApiCore\Util\ParameterTrait;
use PHPUnit\Framework\TestCase;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Container\ContainerInterface as PsrContainerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\DependencyInjection\ServiceLocator;

/**
 * Concrete class using CoreUtilsTrait for testing.
 */
class CoreUtilsTraitTestClass
{
    use CoreUtilsTrait;

    private ?ManagerRegistry $doctrine;
    private ContainerInterface $container;

    public function __construct(?ManagerRegistry $doctrine = null, ?ContainerInterface $container = null)
    {
        $this->doctrine = $doctrine;
        $this->container = $container;
    }

    protected function getDoctrine(): ?ManagerRegistry
    {
        return $this->doctrine;
    }

    protected function getContainer(): ContainerInterface
    {
        return $this->container;
    }

    public function getParameter(string $name): array|bool|string|int|float|\UnitEnum|null
    {
        return $this->container->getParameter($name);
    }

    // Public wrappers for protected methods
    public function callGetEntityManager(): ?ObjectManager
    {
        return $this->getEntityManager();
    }

    public function callGetRepository(string $repository): ObjectRepository
    {
        return $this->getRepository($repository);
    }

    public function callPersistAndFlush($entity): mixed
    {
        return $this->persistAndFlush($entity);
    }

    public function callRemoveAndFlush($entity): void
    {
        $this->removeAndFlush($entity);
    }

    public function callGetUserClassname(): string
    {
        return $this->getUserClassname();
    }

    public function callGetCache(): CacheItemPoolInterface
    {
        return $this->getCache();
    }
}

class PsrCoreUtilsTraitTestClass
{
    use CoreUtilsTrait;
    use DoctrineTrait;
    use ParameterTrait;

    public function __construct(private PsrContainerInterface $container)
    {
    }

    protected function getContainer(): PsrContainerInterface
    {
        return $this->container;
    }

    public function callGetEntityManager(): ?ObjectManager
    {
        return $this->getEntityManager();
    }

    public function callGetCache(): CacheItemPoolInterface
    {
        return $this->getCache();
    }
}

class CoreUtilsTraitTest extends TestCase
{
    public function testGetEntityManager(): void
    {
        $objectManager = $this->createMock(ObjectManager::class);
        $doctrine = $this->createMock(ManagerRegistry::class);
        $doctrine->expects($this->once())
            ->method('getManager')
            ->willReturn($objectManager);

        $container = $this->createMock(ContainerInterface::class);
        $testClass = new CoreUtilsTraitTestClass($doctrine, $container);

        $result = $testClass->callGetEntityManager();

        $this->assertSame($objectManager, $result);
    }

    public function testGetRepository(): void
    {
        $repository = $this->createMock(ObjectRepository::class);
        $doctrine = $this->createMock(ManagerRegistry::class);
        $doctrine->expects($this->once())
            ->method('getRepository')
            ->with('App\Entity\User')
            ->willReturn($repository);

        $container = $this->createMock(ContainerInterface::class);
        $testClass = new CoreUtilsTraitTestClass($doctrine, $container);

        $result = $testClass->callGetRepository('App\Entity\User');

        $this->assertSame($repository, $result);
    }

    public function testPersistAndFlush(): void
    {
        $entity = new \stdClass();
        $entity->name = 'test';

        $objectManager = $this->createMock(ObjectManager::class);
        $objectManager->expects($this->once())
            ->method('persist')
            ->with($entity);
        $objectManager->expects($this->once())
            ->method('flush');

        $doctrine = $this->createMock(ManagerRegistry::class);
        $doctrine->method('getManager')->willReturn($objectManager);

        $container = $this->createMock(ContainerInterface::class);
        $testClass = new CoreUtilsTraitTestClass($doctrine, $container);

        $result = $testClass->callPersistAndFlush($entity);

        $this->assertSame($entity, $result);
    }

    public function testRemoveAndFlush(): void
    {
        $entity = new \stdClass();

        $objectManager = $this->createMock(ObjectManager::class);
        $objectManager->expects($this->once())
            ->method('remove')
            ->with($entity);
        $objectManager->expects($this->once())
            ->method('flush');

        $doctrine = $this->createMock(ManagerRegistry::class);
        $doctrine->method('getManager')->willReturn($objectManager);

        $container = $this->createMock(ContainerInterface::class);
        $testClass = new CoreUtilsTraitTestClass($doctrine, $container);

        $testClass->callRemoveAndFlush($entity);

        // If no exception is thrown, the test passes
        $this->assertTrue(true);
    }

    public function testGetUserClassname(): void
    {
        $container = $this->createMock(ContainerInterface::class);
        $container->expects($this->once())
            ->method('getParameter')
            ->with('easy_api.user_class')
            ->willReturn('App\Entity\User');

        $doctrine = $this->createMock(ManagerRegistry::class);
        $testClass = new CoreUtilsTraitTestClass($doctrine, $container);

        $result = $testClass->callGetUserClassname();

        $this->assertSame('App\Entity\User', $result);
    }

    public function testGetUserClassnameWithInvalidParameter(): void
    {
        $container = $this->createMock(ContainerInterface::class);
        $container->expects($this->once())
            ->method('getParameter')
            ->with('easy_api.user_class')
            ->willReturn(null);

        $testClass = new CoreUtilsTraitTestClass(null, $container);

        $this->expectException(\UnexpectedValueException::class);
        $this->expectExceptionMessage('The parameter "easy_api.user_class" must be a string.');
        $testClass->callGetUserClassname();
    }

    public function testGetCache(): void
    {
        $cache = $this->createMock(CacheItemPoolInterface::class);
        $container = $this->createMock(ContainerInterface::class);
        $container->expects($this->once())
            ->method('get')
            ->with('cache.app')
            ->willReturn($cache);

        $doctrine = $this->createMock(ManagerRegistry::class);
        $testClass = new CoreUtilsTraitTestClass($doctrine, $container);

        $result = $testClass->callGetCache();

        $this->assertSame($cache, $result);
    }

    public function testGetCacheWithPsrServiceLocator(): void
    {
        $cache = $this->createMock(CacheItemPoolInterface::class);
        $container = new ServiceLocator([
            'cache.app' => static fn (): mixed => $cache,
        ]);
        $testClass = new PsrCoreUtilsTraitTestClass($container);

        self::assertSame($cache, $testClass->callGetCache());
    }

    public function testGetEntityManagerWithPsrServiceLocator(): void
    {
        $objectManager = $this->createMock(ObjectManager::class);
        $doctrine = $this->createMock(ManagerRegistry::class);
        $doctrine->expects($this->once())
            ->method('getManager')
            ->willReturn($objectManager);

        $container = new ServiceLocator([
            'doctrine' => static fn (): mixed => $doctrine,
        ]);
        $testClass = new PsrCoreUtilsTraitTestClass($container);

        self::assertSame($objectManager, $testClass->callGetEntityManager());
    }

    public function testGetEntityManagerWithNullDoctrine(): void
    {
        $container = $this->createMock(ContainerInterface::class);
        $testClass = new CoreUtilsTraitTestClass(null, $container);

        $this->expectException(\Error::class);
        $testClass->callGetEntityManager();
    }
}
