<?php

declare(strict_types=1);

namespace Verse\Node;

interface Modifiable extends Node
{
    /** @var list<Modifier> */
    public array $modifiers { get; }
}
