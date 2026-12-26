<?php

declare(strict_types=1);

namespace Verse;

use Verse\Node\Expression\Identifier;
use Verse\Node\Parameter;
use Verse\Node\Type;

final class TsParameter
{
    public static function named(string $name, ?Type $type = null): Parameter
    {
        return new Parameter(new Identifier($name), $type);
    }
}
