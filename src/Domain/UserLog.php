<?php

namespace Milan\KpIntershipTask\Domain;

class UserLog
{
    public function __construct(
        public readonly int $id,
        public readonly int $userId,
        public readonly string $action,
        public readonly string $logTime
    ) {}
}
