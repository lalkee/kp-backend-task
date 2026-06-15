<?php

interface UserRepositoryInterface
{
    public function findByEmail(string $email): ?array;
    public function create(string $email, string $password): int;
}