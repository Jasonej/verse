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
        // `- -x` without parentheses is `--x`, which decrements, and likewise for `+`.
        $joins = $operand instanceof self
            && $operand->operator === $operator
            && in_array($operator, [PrefixOperator::Minus, PrefixOperator::Plus], true);

        $this->operand = $joins
            ? new ParenthesizedExpression($operand)
            : ParenthesizedExpression::whenLooserThan($operand, OperatorPrecedence::Unary);
    }

    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Unary;
    }
}
