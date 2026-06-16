<?php

namespace Milan\KpIntershipTask\Repository;

use Milan\KpIntershipTask\Database\DatabaseInterface;
use Milan\KpIntershipTask\Database\QueryBuilder;
use Milan\KpIntershipTask\Domain\User;

class UserRepository implements UserRepositoryInterface
{
    public function __construct(
        private readonly DatabaseInterface $broker,
        private readonly QueryBuilder $queryBuilder
    )
    {
    }

    public function findByEmail(string $email): ?User
    {
        $builder = clone $this->queryBuilder;

        [$sql, $params] = $builder
            ->select('user')
            ->where('email', $email)
            ->compile();

        $result = $this->broker->select($sql, $params);
        
        if (empty($result)) {
            return null;
        }

        $data = $result[0];
        return new User((int)$data['id'], $data['email'], $data['password']);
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
