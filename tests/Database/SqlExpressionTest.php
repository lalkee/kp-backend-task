<?php

namespace Milan\KpIntershipTask\Tests\Database;

use PHPUnit\Framework\TestCase;
use Milan\KpIntershipTask\Database\SqlExpression;

class SqlExpressionTest extends TestCase
{
    public function testToStringReturnsExpression()
    {
        $expr = new SqlExpression('NOW()');
        $this->assertEquals('NOW()', (string)$expr);
    }
}
