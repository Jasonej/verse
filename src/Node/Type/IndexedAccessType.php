<?php

declare(strict_types=1);

namespace Verse\Node\Type;

use Verse\Node\Type;

final readonly class IndexedAccessType implements Type
{
    public Type $objectType;

    public function __construct(
        Type $objectType,
        public Type $indexType,
    ) {
        $this->objectType = ParenthesizedType::whenLooserThan($objectType, TypePrecedence::Postfix);
    }

    public function precedence(): TypePrecedence
    {
        return TypePrecedence::Postfix;
    }
}
