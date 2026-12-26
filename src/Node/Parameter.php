<?php

declare(strict_types=1);

namespace Verse\Node;

use InvalidArgumentException;
use Verse\Node\Expression\Identifier;

final class Parameter implements Node
{
    public private(set) bool $optional = false;

    public function __construct(
        public readonly Identifier $name,
        public readonly ?Type $type = null,
    ) {}

    /** @param list<self> $parameters */
    public static function assertValidList(array $parameters): void
    {
        $names = [];
        $optional = false;

        foreach ($parameters as $parameter) {
            $name = $parameter->name->name;

            if (in_array($name, $names, true)) {
                throw new InvalidArgumentException("A function cannot have two parameters named '{$name}'.");
            }

            if ($optional && !$parameter->optional) {
                throw new InvalidArgumentException("The required parameter '{$name}' cannot follow an optional one.");
            }

            $names[] = $name;
            $optional = $parameter->optional;
        }
    }

    public function optional(): self
    {
        return clone ($this, ['optional' => true]);
    }
}
