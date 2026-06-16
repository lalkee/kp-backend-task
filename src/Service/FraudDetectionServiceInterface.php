<?php

namespace Milan\KpIntershipTask\Service;

interface FraudDetectionServiceInterface
{

    public function isFraud(string $email, string $ipAddress): bool;
}
