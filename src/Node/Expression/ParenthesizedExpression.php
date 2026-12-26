<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use Verse\Node\Concerns\CanChain;
use Verse\Node\Expression;

final readonly class ParenthesizedExpression implements Expression
{
    use CanChain;

    public function __construct(public Expression $expression) {}

    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Primary;
    }

    public static function whenLooserThan(Expression $expression, OperatorPrecedence $minimum): Expression
    {
        return $expression->precedence()->isLooserThan($minimum) ? new self($expression) : $expression;
    }

    public static function whenStartingWithObject(Expression $expression): Expression
    {
        return self::startsWithObject($expression) ? new self($expression) : $expression;
    }

    private static function startsWithObject(Expression $expression): bool
    {
        return match (true) {
            $expression instanceof BinaryExpression => self::startsWithObject($expression->left),
            $expression instanceof CallExpression,
            $expression instanceof ConstAssertion,
            $expression instanceof PropertyAccessExpression => self::startsWithObject($expression->expression),
            default => $expression instanceof ObjectLiteral,
        };
    }
}
