<?php

use Milan\KpIntershipTask\Validation\ValidatorInterface;
use Milan\KpIntershipTask\Validation\Validator;
use Milan\KpIntershipTask\Service\MailServiceInterface;
use Milan\KpIntershipTask\Service\PhpMailService;
use Milan\KpIntershipTask\Database\DatabaseInterface;
use Milan\KpIntershipTask\Database\DbBroker;
use Milan\KpIntershipTask\Database\QueryBuilder;
use Milan\KpIntershipTask\Database\MySqliConnectionFactory;
use Milan\KpIntershipTask\Service\RegisterUserService;
use Milan\KpIntershipTask\Service\FraudDetectionServiceInterface;
use Milan\KpIntershipTask\Service\MaxMindService;
use Milan\KpIntershipTask\Repository\UserLogRepositoryInterface;
use Milan\KpIntershipTask\Repository\UserLogRepository;
use Milan\KpIntershipTask\Repository\UserRepositoryInterface;
use Milan\KpIntershipTask\Repository\UserRepository;

return [
    QueryBuilder::class => function () {
        return new QueryBuilder();
    },
    MySqliConnectionFactory::class => function () {
        return new MySqliConnectionFactory('db', 'test', 'test', 'kp');
    },
    DbBroker::class => function ($container) {
        return new DbBroker($container->get(MySqliConnectionFactory::class));
    },
    DatabaseInterface::class => function ($container) {
        return $container->get(DbBroker::class);
    },
    UserRepositoryInterface::class => function ($container) {
        return new UserRepository($container->get(DbBroker::class), $container->get(QueryBuilder::class));
    },
    UserLogRepositoryInterface::class => function ($container) {
        return new UserLogRepository($container->get(DbBroker::class), $container->get(QueryBuilder::class));
    },
    FraudDetectionServiceInterface::class => function () {
        return new MaxMindService();
    },
    RegisterUserService::class => function ($container) {
        return new RegisterUserService(
            $container->get(UserRepositoryInterface::class),
            $container->get(UserLogRepositoryInterface::class),
            $container->get(FraudDetectionServiceInterface::class),
            $container->get(MailServiceInterface::class),
            $container->get(ValidatorInterface::class)
        );
    },
    ValidatorInterface::class => function ($container) {
        return new Validator();
    },
    MailServiceInterface::class => function ($container) {
        return new PhpMailService();
    },
];
