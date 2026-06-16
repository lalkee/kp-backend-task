<?php

namespace Milan\KpIntershipTask\Tests\Validation;

use PHPUnit\Framework\TestCase;
use Milan\KpIntershipTask\Validation\Validator;
use Milan\KpIntershipTask\Validation\RuleInterface;

class ValidatorTest extends TestCase
{
    public function testValidatorPassesWithValidData()
    {
        $data = ['email' => 'test@example.com'];
        $validator = new Validator($data);

        $mockRule = $this->createMock(RuleInterface::class);
        $mockRule->method('passes')->willReturn(true);

        $rules = [
            'email' => [$mockRule]
        ];

        $this->assertTrue($validator->validate($rules));
        $this->assertEmpty($validator->errors());
    }

    public function testValidatorFailsWithInvalidData()
    {
        $data = ['email' => 'invalid'];
        $validator = new Validator($data);

        $mockRule = $this->createMock(RuleInterface::class);
        $mockRule->method('passes')->willReturn(false);
        $mockRule->method('message')->willReturn('Invalid email');

        $rules = [
            'email' => [$mockRule]
        ];

        $this->assertFalse($validator->validate($rules));
        $this->assertArrayHasKey('email', $validator->errors());
    }
}
