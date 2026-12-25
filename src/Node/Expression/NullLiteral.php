<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use Verse\Node\Expression;

final readonly class NullLiteral implements Expression
{
    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Primary;
    }
}
