<?php

namespace Milan\KpIntershipTask\Validation\Rules;

use Milan\KpIntershipTask\Validation\AbstractValidationRule;

class EmailFormatRule extends AbstractValidationRule
{
    public function passes(string $attribute, mixed $value, array $data): bool
    {
        return (bool)filter_var($value, FILTER_VALIDATE_EMAIL);
    }

    protected function getDefaultMessage(string $attribute): string
    {
        return "The {$attribute} must be a valid email address.";
    }
}
