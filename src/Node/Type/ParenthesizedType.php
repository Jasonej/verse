<?php

declare(strict_types=1);

namespace Verse\Node\Type;

use Verse\Node\Type;

final readonly class ParenthesizedType implements Type
{
    public function __construct(public Type $type) {}

    public function precedence(): TypePrecedence
    {
        return TypePrecedence::Primary;
    }

    public static function whenLooserThan(Type $type, TypePrecedence $minimum): Type
    {
        return $type->precedence()->isLooserThan($minimum) ? new self($type) : $type;
    }
}
