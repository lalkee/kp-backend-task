<?php

namespace Milan\KpIntershipTask\Repository;

use Milan\KpIntershipTask\Domain\User;

interface UserRepositoryInterface
{
    public function findByEmail(string $email): ?User;
    public function create(string $email, string $password): int;
}
