<?php

namespace Milan\KpIntershipTask\Validation;

abstract class AbstractValidationRule implements RuleInterface
{
    protected ?string $customMessage = null;

    public function __construct(?string $customMessage = null)
    {
        $this->customMessage = $customMessage;
    }

    public function message(string $attribute): string
    {
        return $this->customMessage ?? $this->getDefaultMessage($attribute);
    }

    abstract protected function getDefaultMessage(string $attribute): string;
}
