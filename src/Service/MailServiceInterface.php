<?php

namespace Milan\KpIntershipTask\Service;

interface MailServiceInterface
{
    public function send(string $to, string $subject, string $message): bool;
}
