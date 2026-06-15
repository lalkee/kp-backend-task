<?php

use Milan\KpIntershipTask\Database\DbBroker;
use Milan\KpIntershipTask\Database\QueryBuilder;

class UserRepository implements UserRepositoryInterface
{
    public function __construct(
        private readonly DbBroker $broker,
        private readonly QueryBuilder $queryBuilder
    )
    {
    }

    public function findByEmail(string $email): ?array
    {
        $builder = clone $this->queryBuilder;

        [$sql, $params] = $builder
            ->select('user')
            ->where('email', $email)
            ->compile();

        $result = $this->broker->select($sql, $params);
        return $result[0] ?? null;
    }

    public function create(string $email, string $password): int
    {
        $builder = clone $this->queryBuilder;

        [$sql, $params] = $builder
            ->insert('user', [
                'email' => $email,
                'password' => $password
            ])
            ->compile();

        return $this->broker->insert($sql, $params);
    }
}