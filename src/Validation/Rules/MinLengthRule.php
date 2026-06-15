<?php

namespace Milan\KpIntershipTask\Validation\Rules;

use Milan\KpIntershipTask\Validation\AbstractValidationRule;

class MinLengthRule extends AbstractValidationRule
{
    private int $min;

    public function __construct(int $min, ?string $customMessage = null)
    {
        parent::__construct($customMessage);
        $this->min = $min;
    }

    public function passes(string $attribute, mixed $value, array $data): bool
    {
        return mb_strlen((string)$value) >= $this->min;
    }

    protected function getDefaultMessage(string $attribute): string
    {
        return "The {$attribute} must be at least {$this->min} characters.";
    }
}
