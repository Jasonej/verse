<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use InvalidArgumentException;
use Verse\Node\Concerns\CanChain;
use Verse\Node\Expression;

/**
 * `as const`. TypeScript parses it as an `AsExpression` to a type named `const`; it has its own node here so that
 * `const` can never be used as a type anywhere else.
 */
final readonly class ConstAssertion implements Expression
{
    use CanChain;

    public function __construct(public Expression $expression)
    {
        if (!self::accepts($expression)) {
            throw new InvalidArgumentException('TypeScript only allows `as const` on a literal or an enum member.');
        }
    }

    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Relational;
    }

    private static function accepts(Expression $expression): bool
    {
        return $expression instanceof ArrayLiteral
            || $expression instanceof BooleanLiteral
            || $expression instanceof NumericLiteral
            || $expression instanceof ObjectLiteral
            || $expression instanceof PropertyAccessExpression
            || $expression instanceof StringLiteral
            || (
                $expression instanceof PrefixUnaryExpression
                && $expression->operator === PrefixOperator::Minus
                && $expression->operand instanceof NumericLiteral
            );
    }
}
