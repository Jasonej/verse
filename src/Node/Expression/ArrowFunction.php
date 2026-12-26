<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use Verse\Node\Concerns\CanChain;
use Verse\Node\Expression;
use Verse\Node\Parameter;
use Verse\Node\Statement\Block;
use Verse\Node\Type;

final class ArrowFunction implements Expression
{
    use CanChain;

    public private(set) ?Type $returnType = null;

    public readonly Expression|Block $body;

    /** @param list<Parameter> $parameters */
    public function __construct(
        public readonly array $parameters,
        Expression|Block $body,
    ) {
        Parameter::assertValidList($parameters);

        // A `{` straight after the arrow opens a function body, not an object.
        $this->body = $body instanceof Block ? $body : ParenthesizedExpression::whenStartingWithObject($body);
    }

    public function annotate(Type $returnType): self
    {
        return clone ($this, ['returnType' => $returnType]);
    }

    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Assignment;
    }
}
