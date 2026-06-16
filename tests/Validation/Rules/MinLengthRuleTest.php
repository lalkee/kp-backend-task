<?php

namespace Milan\KpIntershipTask\Tests\Validation\Rules;

use PHPUnit\Framework\TestCase;
use Milan\KpIntershipTask\Validation\Rules\MinLengthRule;

class MinLengthRuleTest extends TestCase
{
    public function testPassesWhenLengthIsEnough()
    {
        $rule = new MinLengthRule(8);
        $this->assertTrue($rule->passes('password', 'password123', []));
    }

    public function testFailsWhenLengthIsTooShort()
    {
        $rule = new MinLengthRule(8);
        $this->assertFalse($rule->passes('password', 'short', []));
    }
}
