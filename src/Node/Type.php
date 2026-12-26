<?php

declare(strict_types=1);

namespace Verse\Node;

use Verse\Node\Type\TypePrecedence;

interface Type extends Node
{
    public function precedence(): TypePrecedence;
}
