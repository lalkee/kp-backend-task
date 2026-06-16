<?php

namespace Milan\KpIntershipTask\Tests\Validation\Rules;

use PHPUnit\Framework\TestCase;
use Milan\KpIntershipTask\Validation\Rules\EmailFormatRule;

class EmailFormatRuleTest extends TestCase
{
    public function testPassesWithValidEmail()
    {
        $rule = new EmailFormatRule();
        $this->assertTrue($rule->passes('email', 'test@example.com', []));
    }

    public function testFailsWithInvalidEmail()
    {
        $rule = new EmailFormatRule();
        $this->assertFalse($rule->passes('email', 'invalid-email', []));
    }
}
