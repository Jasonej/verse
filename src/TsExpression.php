<?php

declare(strict_types=1);

namespace Verse;

use Verse\Node\Expression\Identifier;
use Verse\Node\Expression\StringLiteral;

final class TsExpression
{
    public static function identifier(string $name): Identifier
    {
        return new Identifier($name);
    }

    public static function string(string $value): StringLiteral
    {
        return new StringLiteral($value);
    }
}
