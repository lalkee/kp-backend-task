<?php

namespace Milan\KpIntershipTask\Repository;

use Milan\KpIntershipTask\Database\DatabaseInterface;
use Milan\KpIntershipTask\Database\QueryBuilder;
use Milan\KpIntershipTask\Database\SqlExpression;
use Milan\KpIntershipTask\Domain\UserLog;

class UserLogRepository implements UserLogRepositoryInterface
{
    public function __construct(
        private readonly DatabaseInterface $broker,
        private readonly QueryBuilder $queryBuilder
    )
    {
    }

    public function log(int $userId, string $action): int
    {
        $builder = clone $this->queryBuilder;

        [$sql, $params] = $builder
            ->insert('user_log', [
                'action' => $action,
                'user_id' => $userId,
                'log_time' => new SqlExpression('NOW()')
            ])
            ->compile();

        return $this->broker->insert($sql, $params);
    }
}
