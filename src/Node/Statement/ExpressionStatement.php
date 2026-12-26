<?php

declare(strict_types=1);

namespace Verse\Node\Statement;

use Verse\Node\Expression;
use Verse\Node\Expression\ParenthesizedExpression;
use Verse\Node\Statement;

final readonly class ExpressionStatement implements Statement
{
    public Expression $expression;

    public function __construct(Expression $expression)
    {
        // A statement that opens with `{` is read as a block.
        $this->expression = ParenthesizedExpression::whenStartingWithObject($expression);
    }
}
