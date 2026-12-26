<?php

declare(strict_types=1);

namespace Verse\Node\Type;

use InvalidArgumentException;
use Verse\Node\Expression\Identifier;
use Verse\Node\Expression\ImportedIdentifier;
use Verse\Node\Node;

final readonly class QualifiedName implements Node
{
    public function __construct(
        public Identifier|ImportedIdentifier|self $left,
        public string $right,
    ) {
        if (!Identifier::isIdentifierName($right)) {
            throw new InvalidArgumentException("'{$right}' cannot be written after a dot.");
        }
    }
}
