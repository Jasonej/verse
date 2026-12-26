<?php

declare(strict_types=1);

namespace Verse\Node\Statement;

use Verse\Node\Expression;
use Verse\Node\Statement;

/** Both branches are blocks, so an `else` can never belong to the wrong `if`. */
final readonly class IfStatement implements Statement
{
    public function __construct(
        public Expression $expression,
        public Block $thenStatement,
        public Block|IfStatement|null $elseStatement = null,
    ) {}
}
