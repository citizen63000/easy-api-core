<?php

namespace EasyApiCore\Util;

use Psr\Container\ContainerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface as SymfonyContainerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ContainerBagInterface;

trait ParameterTrait
{
    abstract protected function getContainer(): ContainerInterface;

    public function getParameter(string $name): array|bool|string|int|float|\UnitEnum|null
    {
        $container = $this->getContainer();

        if ($container instanceof SymfonyContainerInterface) {
            return $container->getParameter($name);
        }

        if (!$container->has('parameter_bag')) {
            throw new \LogicException('A Symfony container or a PSR-11 locator providing the "parameter_bag" service is required to retrieve parameters.');
        }

        $parameterBag = $container->get('parameter_bag');

        if (!$parameterBag instanceof ContainerBagInterface) {
            throw new \UnexpectedValueException(\sprintf('The "parameter_bag" service must implement "%s".', ContainerBagInterface::class));
        }

        return $parameterBag->get($name);
    }
}
