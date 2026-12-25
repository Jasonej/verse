<?php

declare(strict_types=1);

namespace Verse\Node\Statement;

use InvalidArgumentException;
use Verse\Node\Concerns\CanExport;
use Verse\Node\Declaration;
use Verse\Node\Expression;
use Verse\Node\Expression\Identifier;
use Verse\Node\Type;

final class VariableStatement implements Declaration
{
    use CanExport;

    public private(set) ?Type $type = null;

    public function __construct(
        public readonly VariableKind $kind,
        public readonly Identifier $name,
        public readonly ?Expression $value = null,
    ) {
        if ($kind === VariableKind::Const && $value === null) {
            throw new InvalidArgumentException('A const declaration needs a value.');
        }
    }

    public function annotate(Type $type): static
    {
        return clone ($this, ['type' => $type]);
    }
}
