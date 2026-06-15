<?php

namespace Milan\KpIntershipTask\Validation\Rules;

use Milan\KpIntershipTask\Validation\AbstractValidationRule;

class ConfirmRule extends AbstractValidationRule
{
    private string $confirmedAttribute;

    public function __construct(string $confirmedAttribute, ?string $customMessage = null)
    {
        parent::__construct($customMessage);
        $this->confirmedAttribute = $confirmedAttribute;
    }

    public function passes(string $attribute, mixed $value, array $data): bool
    {
        return isset($data[$this->confirmedAttribute]) && $value === $data[$this->confirmedAttribute];
    }

    protected function getDefaultMessage(string $attribute): string
    {
        return "The {$attribute} does not match {$this->confirmedAttribute}.";
    }
}
