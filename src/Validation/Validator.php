<?php

namespace Milan\KpIntershipTask\Validation;

class Validator implements ValidatorInterface
{
    protected array $data = [];
    protected array $errors = [];

    public function setData(array $data): void
    {
        $this->data = $data;
    }

    public function validate(array $rules): bool
    {
        $this->errors = [];

        foreach ($rules as $attribute => $attributeRules) {
            $value = $this->data[$attribute] ?? null;

            foreach ($attributeRules as $rule) {
                if (!$rule->passes($attribute, $value, $this->data)) {
                    $this->errors[$attribute][] = $rule->message($attribute);
                }
            }
        }

        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
