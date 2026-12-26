<?php

declare(strict_types=1);

namespace Verse\Node\Type;

use Verse\Node\Type;

final readonly class ArrayType implements Type
{
    public Type $elementType;

    public function __construct(Type $elementType)
    {
        $this->elementType = ParenthesizedType::whenLooserThan($elementType, TypePrecedence::Postfix);
    }

    public function precedence(): TypePrecedence
    {
        return TypePrecedence::Postfix;
    }
}
