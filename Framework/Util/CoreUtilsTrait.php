<?php

namespace EasyApiCore\Util;

use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Persistence\ObjectRepository;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Container\ContainerInterface;

trait CoreUtilsTrait
{
    abstract protected function getDoctrine(): ?ManagerRegistry;

    abstract protected function getParameter(string $name): array|bool|string|int|float|\UnitEnum|null;

    abstract protected function getContainer(): ContainerInterface;

    /**
     * @throws \Exception
     */
    protected function getEntityManager(): ?ObjectManager
    {
        return $this->getDoctrine()->getManager();
    }

    protected function getRepository(string $repository): ObjectRepository
    {
        return $this->getDoctrine()->getRepository($repository);
    }

    /**
     * @throws \Exception
     */
    protected function persistAndFlush($entity): mixed
    {
        $em = $this->getEntityManager();
        $em->persist($entity);
        $em->flush();

        return $entity;
    }

    /**
     * @throws \Exception
     */
    protected function removeAndFlush($entity): void
    {
        $em = $this->getEntityManager();
        $em->remove($entity);
        $em->flush();
    }

    protected function getUserClassname(): string
    {
        $userClassname = $this->getParameter('easy_api.user_class');

        if (!\is_string($userClassname)) {
            throw new \UnexpectedValueException('The parameter "easy_api.user_class" must be a string.');
        }

        return $userClassname;
    }

    /**
     * @throws \Exception
     */
    protected function getCache(): CacheItemPoolInterface
    {
        return $this->getContainer()->get('cache.app');
    }
}
