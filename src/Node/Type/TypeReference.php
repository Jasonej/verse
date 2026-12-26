<?php

declare(strict_types=1);

namespace Verse\Node\Type;

use InvalidArgumentException;
use Verse\Node\Expression\Identifier;
use Verse\Node\Expression\ImportedIdentifier;
use Verse\Node\Type;

final class TypeReference implements Type
{
    /** @var list<Type> */
    public private(set) array $typeArguments = [];

    public function __construct(public readonly Identifier|ImportedIdentifier|QualifiedName $name)
    {
        if ($name instanceof QualifiedName) {
            return;
        }

        $local = $name instanceof ImportedIdentifier ? $name->local : $name;

        if (TypeKeyword::isBuiltInName($local->name)) {
            throw new InvalidArgumentException("'{$local->name}' is a built-in type, not a name to refer to.");
        }
    }

    public function precedence(): TypePrecedence
    {
        return TypePrecedence::Primary;
    }

    public function withTypeArguments(Type ...$typeArguments): self
    {
        return clone ($this, ['typeArguments' => array_values($typeArguments)]);
    }
}
