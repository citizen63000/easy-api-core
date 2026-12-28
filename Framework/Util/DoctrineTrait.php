<?php

namespace EasyApiCore\Util;

use Doctrine\Persistence\ManagerRegistry;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

trait DoctrineTrait
{
    abstract protected function getContainer(): ContainerInterface;

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    protected function getDoctrine(): ?ManagerRegistry
    {
        $container = $this->getContainer();

        if (!$container->has('doctrine')) {
            throw new \LogicException('The DoctrineBundle is not registered in your application. Try running "composer require symfony/orm-pack".');
        }

        $doctrine = $container->get('doctrine');

        if (!$doctrine instanceof ManagerRegistry) {
            throw new \UnexpectedValueException(\sprintf('The "doctrine" service must implement "%s".', ManagerRegistry::class));
        }

        return $doctrine;
    }
}
