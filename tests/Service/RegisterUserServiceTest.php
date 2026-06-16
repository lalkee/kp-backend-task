<?php

namespace Milan\KpIntershipTask\Tests\Service;

use PHPUnit\Framework\TestCase;
use Milan\KpIntershipTask\Service\RegisterUserService;
use Milan\KpIntershipTask\Repository\UserRepositoryInterface;
use Milan\KpIntershipTask\Repository\UserLogRepositoryInterface;
use Milan\KpIntershipTask\Service\FraudDetectionServiceInterface;
use Milan\KpIntershipTask\Service\MailServiceInterface;
use Milan\KpIntershipTask\Validation\ValidatorInterface;

class RegisterUserServiceTest extends TestCase
{
    public function testRegisterFailsWhenFraudDetected()
    {
        $userRepo = $this->createMock(UserRepositoryInterface::class);
        $logRepo = $this->createMock(UserLogRepositoryInterface::class);
        $maxMind = $this->createMock(FraudDetectionServiceInterface::class);
        $mailer = $this->createMock(MailServiceInterface::class);
        $validator = $this->createMock(ValidatorInterface::class);

        // MaxMind says it IS fraud
        $maxMind->method('isFraud')->willReturn(true);

        $service = new RegisterUserService($userRepo, $logRepo, $maxMind, $mailer, $validator);

        $result = $service->register(['email' => 'fraud@email.com'], '127.0.0.1');

        $this->assertFalse($result['success']);
        $this->assertEquals('fraud_detected', $result['error']);
    }

    public function testRegisterFailsWhenValidationFails()
    {
        $userRepo = $this->createMock(UserRepositoryInterface::class);
        $logRepo = $this->createMock(UserLogRepositoryInterface::class);
        $maxMind = $this->createMock(FraudDetectionServiceInterface::class);
        $mailer = $this->createMock(MailServiceInterface::class);
        $validator = $this->createMock(ValidatorInterface::class);

        $maxMind->method('isFraud')->willReturn(false);
        $validator->method('validate')->willReturn(false);
        $validator->method('errors')->willReturn(['email' => ['Invalid email']]);

        $service = new RegisterUserService($userRepo, $logRepo, $maxMind, $mailer, $validator);

        // Missing email/password
        $result = $service->register([], '127.0.0.1');

        $this->assertFalse($result['success']);
        $this->assertArrayHasKey('errors', $result);
    }
}
