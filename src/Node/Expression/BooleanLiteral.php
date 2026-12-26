<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use Verse\Node\Concerns\CanChain;
use Verse\Node\Expression;

final readonly class BooleanLiteral implements Expression
{
    use CanChain;

    public function __construct(public bool $value) {}

    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Primary;
    }
}
