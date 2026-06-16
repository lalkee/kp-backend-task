<?php

namespace Milan\KpIntershipTask\Tests\Validation\Rules;

use PHPUnit\Framework\TestCase;
use Milan\KpIntershipTask\Validation\Rules\ConfirmRule;

class ConfirmRuleTest extends TestCase
{
    public function testPassesWhenValuesMatch()
    {
        $data = ['password' => 'secret123'];
        $rule = new ConfirmRule('password');
        
        $this->assertTrue($rule->passes('password2', 'secret123', $data));
    }

    public function testFailsWhenValuesDoNotMatch()
    {
        $data = ['password' => 'secret123'];
        $rule = new ConfirmRule('password');
        
        $this->assertFalse($rule->passes('password2', 'wrong123', $data));
    }
}
