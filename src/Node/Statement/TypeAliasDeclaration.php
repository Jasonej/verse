<?php

declare(strict_types=1);

namespace Verse\Node\Statement;

use InvalidArgumentException;
use Verse\Node\Concerns\CanExport;
use Verse\Node\Declaration;
use Verse\Node\Expression\Identifier;
use Verse\Node\Type;
use Verse\Node\Type\TypeKeyword;

final class TypeAliasDeclaration implements Declaration
{
    use CanExport;

    public function __construct(
        public readonly Identifier $name,
        public readonly Type $type,
    ) {
        if (TypeKeyword::isBuiltInName($name->name)) {
            throw new InvalidArgumentException("A type alias cannot be named after the built-in type '{$name->name}'.");
        }
    }
}
