<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use Verse\Node\Expression;

final readonly class StringLiteral implements Expression
{
    public function __construct(public string $value) {}

    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Primary;
    }
}
