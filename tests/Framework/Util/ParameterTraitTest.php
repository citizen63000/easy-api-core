<?php

namespace EasyApiCore\Tests\Framework\Util;

use EasyApiCore\Util\ParameterTrait;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface as PsrContainerInterface;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\DependencyInjection\ParameterBag\ContainerBag;
use Symfony\Component\DependencyInjection\ParameterBag\ContainerBagInterface;
use Symfony\Component\DependencyInjection\ServiceLocator;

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
    public function testGetParameterWithSymfonyContainer(): void
    {
        $container = new Container();
        $container->setParameter('app.locale', 'fr');

        $testClass = new ParameterTraitTestClass($container);

        $this->assertSame('fr', $testClass->getParameter('app.locale'));
    }

    public function testGetParameterWithServiceLocator(): void
    {
        $parameterContainer = new Container();
        $parameterContainer->setParameter('app.locale', 'fr');
        $parameterBag = new ContainerBag($parameterContainer);

        $container = new ServiceLocator([
            'parameter_bag' => static fn (): ContainerBagInterface => $parameterBag,
        ]);
        $testClass = new ParameterTraitTestClass($container);

        $this->assertSame('fr', $testClass->getParameter('app.locale'));
    }

    public function testGetParameterWithoutParameterBag(): void
    {
        $container = new ServiceLocator([]);
        $testClass = new ParameterTraitTestClass($container);

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('A Symfony container or a PSR-11 locator providing the "parameter_bag" service is required to retrieve parameters.');
        $testClass->getParameter('app.locale');
    }

    public function testGetParameterWithInvalidParameterBag(): void
    {
        $invalidParameterBag = new \stdClass();
        $container = new ServiceLocator([
            'parameter_bag' => static fn (): \stdClass => $invalidParameterBag,
        ]);
        $testClass = new ParameterTraitTestClass($container);

        $this->expectException(\UnexpectedValueException::class);
        $this->expectExceptionMessage(\sprintf('The "parameter_bag" service must implement "%s".', ContainerBagInterface::class));
        $testClass->getParameter('app.locale');
    }
}
