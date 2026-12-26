<?php

declare(strict_types=1);

namespace Verse\Node\TypeElement;

use Verse\Node\Type;
use Verse\Node\TypeElement;

final class PropertySignature implements TypeElement
{
    public private(set) bool $optional = false;

    public function __construct(
        public readonly string $name,
        public readonly Type $type,
    ) {}

    public function optional(): self
    {
        return clone ($this, ['optional' => true]);
    }
}
