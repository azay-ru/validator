<?php

declare(strict_types=1);

namespace Azay;

use Exception;

final class Validator
{
    const ERROR_CODE = 400;

    /**
     * @throws Exception
     */
    function getValidatedBody(array $body, array $rules, bool $isFilter = false): ?array
    {
        if ($isFilter) {
            $filteredBody = [];
        }

        foreach ($rules as $field => $validator) {
            $item = $body[$field] ?? null;

            // Строка = regexp
            if (is_string($validator)) {
                if (is_null($item)) {
                    throw new Exception( 'Отсутствует обязательное поле ' . $field, self::ERROR_CODE);
                }

                if (!preg_match($validator, strval($item))
                    || (preg_last_error() !== PREG_NO_ERROR)) {
                    throw new Exception('Недопустимое значение в поле ' . $field, self::ERROR_CODE);
                }
                // Кастомная функция
            } elseif
            (is_callable($validator)
                && !$validator($item)) {
                throw new Exception( 'Неудовлетворительное значение в поле ' . $field, self::ERROR_CODE);
            }

            if ($isFilter) {
                $filteredBody[$field] = $item;
            }
        }

        return $isFilter
            ? $filteredBody
            : $body;
    }
}