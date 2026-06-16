<?php

namespace Milan\KpIntershipTask\Service;

class PhpMailService implements MailServiceInterface
{
    public function send(string $to, string $subject, string $message): bool
    {
        //suppress errors as the environment lacks a real mail server
        return @mail($to, $subject, $message);
    }
}
