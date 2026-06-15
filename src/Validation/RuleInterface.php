<?php

namespace Milan\KpIntershipTask\Validation;

interface RuleInterface
{
    public function passes(string $attribute, mixed $value, array $data): bool;
    public function message(string $attribute): string;
}
