<?php

declare(strict_types=1);

namespace Verse\Node\Type;

use Verse\Node\Type;

final readonly class TypeOperator implements Type
{
    public Type $type;

    public function __construct(
        public TypeOperatorKind $operator,
        Type $type,
    ) {
        $this->type = ParenthesizedType::whenLooserThan($type, TypePrecedence::TypeOperator);
    }

    public function precedence(): TypePrecedence
    {
        return TypePrecedence::TypeOperator;
    }
}
