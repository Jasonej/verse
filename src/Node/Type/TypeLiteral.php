<?php

declare(strict_types=1);

namespace Verse\Node\Type;

use Verse\Node\Type;
use Verse\Node\TypeElement;
use Verse\Node\TypeElement\PropertySignature;

final readonly class TypeLiteral implements Type
{
    /** @var list<TypeElement> */
    public array $members;

    public function __construct(TypeElement ...$members)
    {
        $this->members = array_values($members);

        PropertySignature::assertUniqueNames($this->members);
    }

    public function precedence(): TypePrecedence
    {
        return TypePrecedence::Primary;
    }
}
