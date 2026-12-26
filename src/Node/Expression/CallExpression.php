<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use Verse\Node\Concerns\CanChain;
use Verse\Node\Expression;

final readonly class CallExpression implements Expression
{
    use CanChain;

    public Expression $expression;

    /** @var list<Expression> */
    public array $arguments;

    public function __construct(Expression $expression, Expression ...$arguments)
    {
        $this->expression = ParenthesizedExpression::whenLooserThan($expression, OperatorPrecedence::Member);
        $this->arguments = array_values($arguments);
    }

    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Member;
    }
}
