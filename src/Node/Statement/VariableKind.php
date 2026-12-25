<?php

declare(strict_types=1);

namespace Verse\Node\Statement;

enum VariableKind: string
{
    case Const = 'const';
    case Let = 'let';
    case Var = 'var';
}
