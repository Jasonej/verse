<?php

declare(strict_types=1);

namespace Verse\Node\Concerns;

use Verse\Node\Modifier;

trait HasModifiers
{
    /** @var list<Modifier> */
    public private(set) array $modifiers = [];

    private function addModifier(Modifier $modifier): static
    {
        return clone ($this, ['modifiers' => array_values(array_filter(
            Modifier::cases(),
            fn(Modifier $case): bool => $case === $modifier || in_array($case, $this->modifiers, true),
        ))]);
    }
}
