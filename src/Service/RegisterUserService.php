<?php

namespace Milan\KpIntershipTask\Service;

use Milan\KpIntershipTask\Validation\ValidatorInterface;
use Milan\KpIntershipTask\Validation\Rules\RequiredRule;
use Milan\KpIntershipTask\Validation\Rules\EmailFormatRule;
use Milan\KpIntershipTask\Validation\Rules\MinLengthRule;
use Milan\KpIntershipTask\Validation\Rules\ConfirmRule;
use Milan\KpIntershipTask\Validation\Rules\UniqueEmailRule;
use Milan\KpIntershipTask\Repository\UserLogRepositoryInterface;
use Milan\KpIntershipTask\Repository\UserRepositoryInterface;

class RegisterUserService
{
    public function __construct(
        private readonly UserRepositoryInterface        $userRepository,
        private readonly UserLogRepositoryInterface     $userLogRepository,
        private readonly FraudDetectionServiceInterface $maxMindService,
        private readonly MailServiceInterface           $mailService,
        private readonly ValidatorInterface             $validator
    ) {}

    public function register(array $data, string $ipAddress): array
    {
        if ($this->maxMindService->isFraud($data['email'] ?? '', $ipAddress)) {
             return ['success' => false, 'error' => 'fraud_detected'];
        }

        $this->validator->setData($data);
        
        $rules = [
            'email' => [new RequiredRule(), new EmailFormatRule(), new UniqueEmailRule($this->userRepository)],
            'password' => [new RequiredRule(), new MinLengthRule(8)],
            'password2' => [new RequiredRule(), new ConfirmRule('password')]
        ];
        
        if (!$this->validator->validate($rules)) {
            return ['success' => false, 'errors' => $this->validator->errors()];
        }
        
        $userId = $this->userRepository->create($data['email'], $data['password']);
        
        $this->mailService->send($data['email'], 'Dobro došli', 'Dobro dosli na nas sajt.');

        $logId = $this->userLogRepository->log($userId, 'register');
        
        return [
            'success' => true, 
            'userId' => $userId,
            'logId' => $logId
        ];
    }
}
