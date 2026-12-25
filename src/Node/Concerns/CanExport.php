<?php

declare(strict_types=1);

namespace Verse\Node\Concerns;

use Verse\Node\Modifier;

trait CanExport
{
    use HasModifiers;

    public function export(): static
    {
        return $this->addModifier(Modifier::Export);
    }
}
