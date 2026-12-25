<?php

declare(strict_types=1);

namespace Verse\Node\Type;

use InvalidArgumentException;
use Verse\Node\Expression\Identifier;
use Verse\Node\Type;

final readonly class TypeReference implements Type
{
    public function __construct(public Identifier $name)
    {
        if (TypeKeyword::isBuiltInName($name->name)) {
            throw new InvalidArgumentException("'{$name->name}' is a built-in type, not a name to refer to.");
        }
    }
}
