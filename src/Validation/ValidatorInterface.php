<?php

namespace Milan\KpIntershipTask\Validation;

interface ValidatorInterface
{
    public function setData(array $data): void;
    public function validate(array $rules): bool;
    public function errors(): array;
}
