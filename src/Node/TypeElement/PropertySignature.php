<?php

declare(strict_types=1);

namespace Verse\Node\TypeElement;

use InvalidArgumentException;
use Verse\Node\Type;
use Verse\Node\TypeElement;

final class PropertySignature implements TypeElement
{
    public private(set) bool $optional = false;

    public function __construct(
        public readonly string $name,
        public readonly Type $type,
    ) {}

    /** @param list<TypeElement> $members */
    public static function assertUniqueNames(array $members): void
    {
        $names = [];

        foreach ($members as $member) {
            if (!$member instanceof self) {
                continue;
            }

            if (in_array($member->name, $names, true)) {
                throw new InvalidArgumentException("A type cannot have two '{$member->name}' properties.");
            }

            $names[] = $member->name;
        }
    }

    public function optional(): self
    {
        return clone ($this, ['optional' => true]);
    }
}
