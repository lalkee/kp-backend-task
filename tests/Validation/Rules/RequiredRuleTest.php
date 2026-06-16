<?php

namespace Milan\KpIntershipTask\Tests\Validation\Rules;

use PHPUnit\Framework\TestCase;
use Milan\KpIntershipTask\Validation\Rules\RequiredRule;

class RequiredRuleTest extends TestCase
{
    public function testPassesWhenValueIsSet()
    {
        $rule = new RequiredRule();
        $this->assertTrue($rule->passes('email', 'test@example.com', []));
    }

    public function testFailsWhenValueIsEmpty()
    {
        $rule = new RequiredRule();
        $this->assertFalse($rule->passes('email', '', []));
        $this->assertFalse($rule->passes('email', null, []));
    }
}
