<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use Verse\Node\Concerns\CanChain;
use Verse\Node\Expression;
use Verse\Node\Parameter;
use Verse\Node\Type;

final class ArrowFunction implements Expression
{
    use CanChain;

    public private(set) ?Type $returnType = null;

    public readonly Expression $body;

    /** @param list<Parameter> $parameters */
    public function __construct(
        public readonly array $parameters,
        Expression $body,
    ) {
        Parameter::assertValidList($parameters);

        // A `{` straight after the arrow opens a function body, not an object.
        $this->body = self::startsWithObject($body) ? new ParenthesizedExpression($body) : $body;
    }

    public function annotate(Type $returnType): self
    {
        return clone ($this, ['returnType' => $returnType]);
    }

    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Assignment;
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
