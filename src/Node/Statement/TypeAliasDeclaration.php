<?php

declare(strict_types=1);

namespace Verse\Node\Statement;

use InvalidArgumentException;
use Verse\Node\Concerns\CanExport;
use Verse\Node\Declaration;
use Verse\Node\Expression\Identifier;
use Verse\Node\Type;

final class TypeAliasDeclaration implements Declaration
{
    use CanExport;

    private const array BUILT_IN_TYPES = [
        'any', 'bigint', 'boolean', 'never', 'number', 'object', 'string', 'symbol', 'undefined', 'unknown',
    ];

    public function __construct(
        public readonly Identifier $name,
        public readonly Type $type,
    ) {
        if (in_array($name->name, self::BUILT_IN_TYPES, true)) {
            throw new InvalidArgumentException("A type alias cannot be named after the built-in type '{$name->name}'.");
        }
    }
}
