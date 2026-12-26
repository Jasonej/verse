<?php

declare(strict_types=1);

namespace Verse\Node\Statement;

use Verse\Node\Expression;
use Verse\Node\Statement;

final readonly class ReturnStatement implements Statement
{
    public function __construct(public ?Expression $expression = null) {}
}
