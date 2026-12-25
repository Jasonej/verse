<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use Verse\Node\Expression;

final readonly class ParenthesizedExpression implements Expression
{
    public function __construct(public Expression $expression) {}

    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Primary;
    }

    public static function whenLooserThan(Expression $expression, OperatorPrecedence $minimum): Expression
    {
        return $expression->precedence()->isLooserThan($minimum) ? new self($expression) : $expression;
    }
}
