<?php

namespace Milan\KpIntershipTask\Service;

class MaxMindService implements FraudDetectionServiceInterface
{
    public function isFraud(string $email, string $ipAddress): bool
    {
        return str_contains($email, 'fraud');
    }
}
