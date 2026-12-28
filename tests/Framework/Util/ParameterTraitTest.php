<?php

namespace EasyApiCore\Tests\Framework\Util;

use EasyApiCore\Util\ParameterTrait;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface as PsrContainerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface as SymfonyContainerInterface;

class ParameterTraitTestClass
{
    use ParameterTrait;

    public function __construct(private PsrContainerInterface $container)
    {
    }

    protected function getContainer(): PsrContainerInterface
    {
        return $this->container;
    }
}

class ParameterTraitTest extends TestCase
{
    public function testGetParameter(): void
    {
        $container = $this->createMock(SymfonyContainerInterface::class);
        $container->expects($this->once())
            ->method('getParameter')
            ->with('app.locale')
            ->willReturn('fr');

        $testClass = new ParameterTraitTestClass($container);

        $this->assertSame('fr', $testClass->getParameter('app.locale'));
    }

    public function testGetParameterWithUnsupportedContainer(): void
    {
        $container = $this->createMock(PsrContainerInterface::class);
        $testClass = new ParameterTraitTestClass($container);

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage(\sprintf('The container must implement "%s" to retrieve parameters.', SymfonyContainerInterface::class));
        $testClass->getParameter('app.locale');
    }
}
