<?php

declare(strict_types=1);

namespace Verse\Node\ObjectElement;

use Verse\Node\Expression;
use Verse\Node\ObjectElement;

final readonly class PropertyAssignment implements ObjectElement
{
    public function __construct(
        public string $name,
        public Expression $value,
    ) {}
}
