<?php

namespace EasyApiCore\Util;

use Psr\Container\ContainerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface as SymfonyContainerInterface;

trait ParameterTrait
{
    abstract protected function getContainer(): ContainerInterface;

    public function getParameter(string $name): array|bool|string|int|float|\UnitEnum|null
    {
        $container = $this->getContainer();

        if (!$container instanceof SymfonyContainerInterface) {
            throw new \LogicException(\sprintf('The container must implement "%s" to retrieve parameters.', SymfonyContainerInterface::class));
        }

        return $container->getParameter($name);
    }
}
