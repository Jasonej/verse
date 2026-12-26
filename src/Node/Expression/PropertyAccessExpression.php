<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use InvalidArgumentException;
use Verse\Node\Concerns\CanChain;
use Verse\Node\Expression;

final readonly class PropertyAccessExpression implements Expression
{
    use CanChain;

    public Expression $expression;

    public function __construct(
        Expression $expression,
        public string $name,
    ) {
        if (!Identifier::isIdentifierName($name)) {
            throw new InvalidArgumentException("'{$name}' cannot be written after a dot.");
        }

        // `1.toString` is a syntax error: the dot reads as a decimal point.
        $this->expression = $expression instanceof NumericLiteral
            ? new ParenthesizedExpression($expression)
            : ParenthesizedExpression::whenLooserThan($expression, OperatorPrecedence::Member);
    }

    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Member;
    }
}
