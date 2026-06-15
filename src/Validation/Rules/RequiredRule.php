<?php

namespace Milan\KpIntershipTask\Validation\Rules;

use Milan\KpIntershipTask\Validation\AbstractValidationRule;

class RequiredRule extends AbstractValidationRule
{
    public function passes(string $attribute, mixed $value, array $data): bool
    {
        if (is_array($value)) {
            return !empty($value);
        }
        return !empty($value) || $value === '0' || $value === 0;
    }

    protected function getDefaultMessage(string $attribute): string
    {
        return "The {$attribute} field is required.";
    }
}
