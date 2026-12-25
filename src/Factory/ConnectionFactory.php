<?php

declare(strict_types=1);

namespace LesDatabase\Factory;

use NoDiscard;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Exception;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

final class ConnectionFactory
{
    /**
     * @throws Exception
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    #[NoDiscard]
    public function __invoke(ContainerInterface $container, string $name): Connection
    {
        $config = $container->get('config');

        assert(is_array($config));
        assert(is_array($config['databases']));
        assert(is_array($config['databases'][$name]));

        /** @psalm-suppress MixedArgumentTypeCoercion */
        // @phpstan-ignore argument.type
        return DriverManager::getConnection($config['databases'][$name]);
    }
}
