<?php

declare(strict_types=1);

namespace Verse\Node\Type;

use Verse\Node\Type;

final readonly class KeywordType implements Type
{
    public function __construct(public TypeKeyword $keyword) {}

    public function precedence(): TypePrecedence
    {
        return TypePrecedence::Primary;
    }
}
