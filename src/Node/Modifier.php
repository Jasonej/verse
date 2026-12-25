<?php

declare(strict_types=1);

namespace Verse\Node;

enum Modifier: string
{
    case Export = 'export';
    case Default = 'default';
    case Declare = 'declare';
    case Public = 'public';
    case Private = 'private';
    case Protected = 'protected';
    case Abstract = 'abstract';
    case Static = 'static';
    case Override = 'override';
    case Readonly = 'readonly';
    case Accessor = 'accessor';
    case Async = 'async';
    case Const = 'const';
    case In = 'in';
    case Out = 'out';
}
