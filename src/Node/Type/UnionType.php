<?php

declare(strict_types=1);

namespace Verse\Node\Type;

use InvalidArgumentException;
use Verse\Node\Type;

final readonly class UnionType implements Type
{
    /** @var non-empty-list<Type> */
    public array $types;

    public function __construct(Type ...$types)
    {
        if ($types === []) {
            throw new InvalidArgumentException('A union needs at least one type.');
        }

        $this->types = array_map(
            fn(Type $type): Type => ParenthesizedType::whenLooserThan($type, TypePrecedence::Union),
            array_values($types),
        );
    }

    public function precedence(): TypePrecedence
    {
        return TypePrecedence::Union;
    }
}
