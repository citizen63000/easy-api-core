<?php

namespace EasyApiCore\Tests\Framework\Util;

use Doctrine\Persistence\ManagerRegistry;
use EasyApiCore\Util\DoctrineTrait;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;

class DoctrineTraitTestClass
{
    use DoctrineTrait;

    public function __construct(private ContainerInterface $container)
    {
    }

    protected function getContainer(): ContainerInterface
    {
        return $this->container;
    }

    public function callGetDoctrine(): ?ManagerRegistry
    {
        return $this->getDoctrine();
    }
}

class DoctrineTraitTest extends TestCase
{
    public function testGetDoctrine(): void
    {
        $doctrine = $this->createMock(ManagerRegistry::class);
        $container = $this->createMock(ContainerInterface::class);
        $container->expects($this->once())
            ->method('has')
            ->with('doctrine')
            ->willReturn(true);
        $container->expects($this->once())
            ->method('get')
            ->with('doctrine')
            ->willReturn($doctrine);

        $testClass = new DoctrineTraitTestClass($container);

        $this->assertSame($doctrine, $testClass->callGetDoctrine());
    }

    public function testGetDoctrineWithoutDoctrineBundle(): void
    {
        $container = $this->createMock(ContainerInterface::class);
        $container->expects($this->once())
            ->method('has')
            ->with('doctrine')
            ->willReturn(false);
        $container->expects($this->never())->method('get');

        $testClass = new DoctrineTraitTestClass($container);

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('The DoctrineBundle is not registered in your application. Try running "composer require symfony/orm-pack".');
        $testClass->callGetDoctrine();
    }

    public function testGetDoctrineWithInvalidService(): void
    {
        $container = $this->createMock(ContainerInterface::class);
        $container->expects($this->once())
            ->method('has')
            ->with('doctrine')
            ->willReturn(true);
        $container->expects($this->once())
            ->method('get')
            ->with('doctrine')
            ->willReturn(new \stdClass());

        $testClass = new DoctrineTraitTestClass($container);

        $this->expectException(\UnexpectedValueException::class);
        $this->expectExceptionMessage(\sprintf('The "doctrine" service must implement "%s".', ManagerRegistry::class));
        $testClass->callGetDoctrine();
    }
}
