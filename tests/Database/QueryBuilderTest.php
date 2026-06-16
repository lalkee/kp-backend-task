<?php

namespace Milan\KpIntershipTask\Tests\Database;

use PHPUnit\Framework\TestCase;
use Milan\KpIntershipTask\Database\QueryBuilder;
use Milan\KpIntershipTask\Database\SqlExpression;

class QueryBuilderTest extends TestCase
{
    public function testSelectQueryConstruction()
    {
        $builder = new QueryBuilder();
        [$sql, $params] = $builder
            ->select('user', ['email'])
            ->where('email', 'test@example.com')
            ->compile();

        $this->assertEquals('SELECT email FROM user WHERE email = ?', $sql);
        $this->assertEquals(['test@example.com'], $params);
    }

    public function testInsertQueryConstructionWithSqlExpression()
    {
        $builder = new QueryBuilder();
        [$sql, $params] = $builder
            ->insert('user_log', [
                'action' => 'login',
                'log_time' => new SqlExpression('NOW()')
            ])
            ->compile();

        $this->assertEquals('INSERT INTO user_log (action, log_time) VALUES (?, NOW())', $sql);
        $this->assertEquals(['login'], $params);
    }
}
