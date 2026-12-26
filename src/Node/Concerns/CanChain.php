<?php

declare(strict_types=1);

namespace Verse\Node\Concerns;

use Verse\Node\Expression;
use Verse\Node\Expression\CallExpression;
use Verse\Node\Expression\PropertyAccessExpression;

/**
 * What can follow any expression, so that a chain is written in the order it prints.
 *
 * @phpstan-require-implements Expression
 */
trait CanChain
{
    public function call(Expression ...$arguments): CallExpression
    {
        return new CallExpression($this, ...$arguments);
    }

    public function propertyAccess(string $name): PropertyAccessExpression
    {
        return new PropertyAccessExpression($this, $name);
    }
}
