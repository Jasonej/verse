<?php

declare(strict_types=1);

namespace Verse\Node\Statement;

use InvalidArgumentException;
use Verse\Node\Concerns\CanExport;
use Verse\Node\Declaration;
use Verse\Node\Expression\Identifier;
use Verse\Node\Type\TypeKeyword;
use Verse\Node\Type\TypeReference;
use Verse\Node\TypeElement;
use Verse\Node\TypeElement\PropertySignature;

final class InterfaceDeclaration implements Declaration
{
    use CanExport;

    /** @var list<TypeReference> */
    public private(set) array $heritage = [];

    /** @var list<TypeElement> */
    public readonly array $members;

    public function __construct(
        public readonly Identifier $name,
        TypeElement ...$members,
    ) {
        if (TypeKeyword::isBuiltInName($name->name)) {
            throw new InvalidArgumentException("An interface cannot be named after the built-in type '{$name->name}'.");
        }

        $this->members = array_values($members);

        PropertySignature::assertUniqueNames($this->members);
    }

    public function extends(TypeReference ...$types): self
    {
        return clone ($this, ['heritage' => array_values($types)]);
    }
}
