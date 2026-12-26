<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

/** How tightly an expression binds, loosest first. */
enum OperatorPrecedence
{
    case Relational;
    case Unary;
    case Member;
    case Primary;

    public function isLooserThan(self $other): bool
    {
        return array_search($this, self::cases(), true) < array_search($other, self::cases(), true);
    }
}
