<?php

namespace Milan\KpIntershipTask\Tests\Validation\Rules;

use PHPUnit\Framework\TestCase;
use Milan\KpIntershipTask\Validation\Rules\UniqueEmailRule;
use Milan\KpIntershipTask\Repository\UserRepositoryInterface;
use Milan\KpIntershipTask\Domain\User;

class UniqueEmailRuleTest extends TestCase
{
    public function testPassesWhenEmailDoesNotExist()
    {
        $userRepo = $this->createMock(UserRepositoryInterface::class);
        $userRepo->method('findByEmail')->willReturn(null);

        $rule = new UniqueEmailRule($userRepo);
        $this->assertTrue($rule->passes('email', 'new@example.com', []));
    }

    public function testFailsWhenEmailExists()
    {
        $userRepo = $this->createMock(UserRepositoryInterface::class);
        $user = new User(1, 'existing@example.com', 'password');
        $userRepo->method('findByEmail')->willReturn($user);

        $rule = new UniqueEmailRule($userRepo);
        $this->assertFalse($rule->passes('email', 'existing@example.com', []));
    }
}
