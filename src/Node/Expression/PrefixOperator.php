<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

enum PrefixOperator: string
{
    case Exclamation = '!';
    case Minus = '-';
    case Plus = '+';
    case Tilde = '~';
}
