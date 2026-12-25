<?php

declare(strict_types=1);

namespace Verse;

use Verse\Node\Expression;
use Verse\Node\Expression\Identifier;
use Verse\Node\Expression\ObjectLiteral;
use Verse\Node\Expression\StringLiteral;
use Verse\Node\ObjectElement;
use Verse\Node\ObjectElement\PropertyAssignment;

final class TsExpression
{
    public static function identifier(string $name): Identifier
    {
        return new Identifier($name);
    }

    public static function object(ObjectElement ...$elements): ObjectLiteral
    {
        return new ObjectLiteral(...$elements);
    }

    public static function property(string $name, Expression $value): PropertyAssignment
    {
        return new PropertyAssignment($name, $value);
    }

    public static function string(string $value): StringLiteral
    {
        return new StringLiteral($value);
    }
}
