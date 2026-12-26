<?php

declare(strict_types=1);

namespace Verse\Node\Type;

use InvalidArgumentException;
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

        $this->assertUniqueNames();
    }

    public function precedence(): TypePrecedence
    {
        return TypePrecedence::Primary;
    }

    private function assertUniqueNames(): void
    {
        $names = [];

        foreach ($this->members as $member) {
            if (!$member instanceof PropertySignature) {
                continue;
            }

            if (in_array($member->name, $names, true)) {
                throw new InvalidArgumentException("An object type cannot have two '{$member->name}' properties.");
            }

            $names[] = $member->name;
        }
    }
}
