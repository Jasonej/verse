<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use Verse\Node\Concerns\CanChain;
use Verse\Node\Expression;

final readonly class BinaryExpression implements Expression
{
    use CanChain;

    public Expression $left;

    public Expression $right;

    public function __construct(
        Expression $left,
        public BinaryOperator $operator,
        Expression $right,
    ) {
        $this->left = $this->operand($left, isLeft: true);
        $this->right = $this->operand($right, isLeft: false);
    }

    public function precedence(): OperatorPrecedence
    {
        return $this->operator->precedence();
    }

    private function operand(Expression $operand, bool $isLeft): Expression
    {
        if ($this->requiresParentheses($operand, $isLeft)) {
            return new ParenthesizedExpression($operand);
        }

        return $operand;
    }

    private function requiresParentheses(Expression $operand, bool $isLeft): bool
    {
        $precedence = $this->operator->precedence();
        $isExponentiation = $this->operator === BinaryOperator::AsteriskAsterisk;

        // TypeScript rejects these without parentheses, whatever their precedence says.
        if ($isExponentiation && $isLeft && $operand->precedence() === OperatorPrecedence::Unary) {
            return true;
        }

        if (
            $this->operator === BinaryOperator::QuestionQuestion
            && $operand instanceof self
            && in_array($operand->operator, [BinaryOperator::AmpersandAmpersand, BinaryOperator::BarBar], true)
        ) {
            return true;
        }

        if ($operand->precedence() !== $precedence) {
            return $operand->precedence()->isLooserThan($precedence);
        }

        // Operators of equal precedence group from the left, except `**`, which groups from the right.
        return $isLeft === $isExponentiation;
    }
}
