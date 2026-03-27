<?php

declare(strict_types=1);

namespace Azay;

use Exception;

final class Validator
{
    const ERROR_CODE = 400;
    private $value;

    /**
     * @throws Exception
     */
    function validate(array $body, array $rules, bool $isFilter = false): ?array
    {
        if ($isFilter) {
            $filteredBody = [];
        }

        foreach ($rules as $field => $validator) {
            $item = $body[$field] ?? null;

            $this->setValue($item);


            if (is_array($validator)) {

            } // Строка = regexp
            elseif (is_string($validator)) {
                if (is_null($item)) {
                    throw new Exception("Required field '$field' is missing", self::ERROR_CODE);
                }

                if (!preg_match($validator, strval($item))
                    || (preg_last_error() !== PREG_NO_ERROR)) {
                    throw new Exception("Invalid value in the field '$field'", self::ERROR_CODE);
                }
                // Кастомная функция
            } elseif
            (is_callable($validator)
                && !$validator($item)) {
                throw new Exception("Unsatisfactory value in the field '$field'", self::ERROR_CODE);
            }

            if ($isFilter) {
                $filteredBody[$field] = $item;
            }
        }

        return $isFilter
            ? $filteredBody
            : $body;
    }

    private function setValue($value): void
    {
        $this->value = $value;
    }

    public function int($param): bool
    {
        return is_int($param);
    }

    public function interval(integer $min = 0, integer $max = PHP_INT_MAX): bool
    {
        return true;
    }
}