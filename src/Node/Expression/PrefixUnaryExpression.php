<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use Verse\Node\Concerns\CanChain;
use Verse\Node\Expression;

final readonly class PrefixUnaryExpression implements Expression
{
    use CanChain;

    public Expression $operand;

    public function __construct(
        public PrefixOperator $operator,
        Expression $operand,
    ) {
        // A minus on a minus would otherwise print as `--`, which decrements.
        $this->operand = $operand instanceof self
            ? new ParenthesizedExpression($operand)
            : ParenthesizedExpression::whenLooserThan($operand, OperatorPrecedence::Unary);
    }

    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Unary;
    }
}
