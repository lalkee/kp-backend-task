<?php

namespace Milan\KpIntershipTask\Http;

class Request
{
    private array $params;
    private ?string $ipAddress;

    public function __construct()
    {
        $this->params = $_REQUEST;
        $this->ipAddress = $this->getClientIpAddress();
    }

    public function get(string $key, $default = null)
    {
        return $this->params[$key] ?? $default;
    }

    public function all(): array
    {
        return $this->params;
    }

    public function getIpAddress(): string
    {
        return $this->ipAddress;
    }

    private function getClientIpAddress(): ?string
    {
        return $_SERVER['REMOTE_ADDR'] ?? null;
    }
}
