<?php

namespace Milan\KpIntershipTask\Repository;

use Milan\KpIntershipTask\Domain\UserLog;

interface UserLogRepositoryInterface
{
    public function log(int $userId, string $action): int;
}
