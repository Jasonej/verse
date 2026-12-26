<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use Verse\Node\Concerns\CanChain;
use Verse\Node\Expression;

final readonly class ArrayLiteral implements Expression
{
    use CanChain;

    /** @var list<Expression> */
    public array $elements;

    public function __construct(Expression ...$elements)
    {
        $this->elements = array_values($elements);
    }

    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Primary;
    }
}
