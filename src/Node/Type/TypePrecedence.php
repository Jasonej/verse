<?php

declare(strict_types=1);

namespace Verse\Node\Type;

/** How tightly a type binds, loosest first. */
enum TypePrecedence
{
    case Function;
    case Union;
    case TypeOperator;
    case Postfix;
    case Primary;

    public function isLooserThan(self $other): bool
    {
        return array_search($this, self::cases(), true) < array_search($other, self::cases(), true);
    }
}
