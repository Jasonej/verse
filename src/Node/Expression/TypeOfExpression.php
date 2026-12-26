<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use Verse\Node\Concerns\CanChain;
use Verse\Node\Expression;

final readonly class TypeOfExpression implements Expression
{
    use CanChain;

    public Expression $expression;

    public function __construct(Expression $expression)
    {
        $this->expression = ParenthesizedExpression::whenLooserThan($expression, OperatorPrecedence::Unary);
    }

    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Unary;
    }
}
