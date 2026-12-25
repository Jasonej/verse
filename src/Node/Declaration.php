<?php

declare(strict_types=1);

namespace Verse\Node;

interface Declaration extends Modifiable, Statement
{
    public function export(): static;
}
