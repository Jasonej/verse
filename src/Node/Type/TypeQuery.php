<?php

declare(strict_types=1);

namespace Verse\Node\Type;

use Verse\Node\Expression\Identifier;
use Verse\Node\Expression\ImportedIdentifier;
use Verse\Node\Type;

final readonly class TypeQuery implements Type
{
    public function __construct(public Identifier|ImportedIdentifier $name) {}

    public function precedence(): TypePrecedence
    {
        // TypeScript reads `typeof x[K]` as `(typeof x)[K]`, but a person is likely to read `typeof (x[K])`. Binding
        // looser than `Primary`, against TypeScript's grammar, writes the parentheses for them.
        return TypePrecedence::TypeOperator;
    }
}
