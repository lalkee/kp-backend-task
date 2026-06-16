<?php

namespace Milan\KpIntershipTask\Validation\Rules;

use Milan\KpIntershipTask\Validation\RuleInterface;
use Milan\KpIntershipTask\Repository\UserRepositoryInterface;

class UniqueEmailRule implements RuleInterface
{
    public function __construct(private readonly UserRepositoryInterface $userRepository)
    {
    }

    public function passes(string $attribute, mixed $value, array $data): bool
    {
        return $this->userRepository->findByEmail((string)$value) === null;
    }

    public function message(string $attribute): string
    {
        return "Email already exists.";
    }
}
