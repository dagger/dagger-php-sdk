<?php

namespace Dagger\Client;

use BackedEnum;
use GraphQL\QueryBuilder\AbstractQueryBuilder;
use GraphQL\QueryBuilder\QueryBuilder as GqlQueryBuilder;
use GraphQL\RawObject;

class QueryBuilder extends GqlQueryBuilder
{
    public function setArgument(string $argumentName, $argumentValue): QueryBuilder|AbstractQueryBuilder
    {
        if ($argumentValue instanceof IdAble) {
            $argumentValue = $argumentValue->id();
        }

        if ($argumentValue instanceof AbstractScalar) {
            $argumentValue = $argumentValue->getValue();
        }

        return parent::setArgument($argumentName, self::stringLiterals($argumentValue));
    }

    /**
     * The GraphQL client writes a string with a newline as a raw block string,
     * where the engine rejects control characters such as ESC. A JSON string
     * literal is a valid GraphQL string literal that escapes them all.
     */
    public static function stringLiterals(mixed $value): mixed
    {
        return match (true) {
            is_string($value) => new RawObject(json_encode(
                $value,
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE,
            )),
            is_array($value) => array_map(self::stringLiterals(...), $value),
            default => $value,
        };
    }
}
