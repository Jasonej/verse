<?php

declare(strict_types=1);

namespace Verse\Node\Statement;

use InvalidArgumentException;
use Verse\Node\Expression;
use Verse\Node\Expression\Identifier;
use Verse\Node\Statement;

final class VariableStatement implements Statement
{
    public function __construct(
        public readonly VariableKind $kind,
        public readonly Identifier $name,
        public readonly ?Expression $value = null,
    ) {
        if ($kind === VariableKind::Const && $value === null) {
            throw new InvalidArgumentException('A const declaration needs a value.');
        }
    }
}
