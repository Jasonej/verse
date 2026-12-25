<?php

declare(strict_types=1);

namespace Verse\Node\Type;

enum TypeKeyword: string
{
    case Any = 'any';
    case Bigint = 'bigint';
    case Boolean = 'boolean';
    case Never = 'never';
    case Number = 'number';
    case String = 'string';
    case Symbol = 'symbol';
    case Undefined = 'undefined';
    case Unknown = 'unknown';
    case Void = 'void';

    public static function isBuiltInName(string $name): bool
    {
        return $name === 'object' || self::tryFrom($name) !== null;
    }
}
