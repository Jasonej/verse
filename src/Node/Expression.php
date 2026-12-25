<?php

declare(strict_types=1);

namespace Verse\Node;

use Verse\Node\Expression\OperatorPrecedence;

interface Expression extends Node
{
    public function precedence(): OperatorPrecedence;
}
