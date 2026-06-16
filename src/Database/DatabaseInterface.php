<?php

namespace Milan\KpIntershipTask\Database;

interface DatabaseInterface
{
    public function select(string $sql, array $params = []): array;
    public function insert(string $sql, array $params = []): int;
}
