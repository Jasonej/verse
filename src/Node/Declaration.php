<?php

declare(strict_types=1);

namespace Verse\Node;

use Verse\Node\Expression\Identifier;

interface Declaration extends Modifiable, Statement
{
    public Identifier $name { get; }

    public function export(): static;
}
