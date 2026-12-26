<?php

declare(strict_types=1);

namespace Verse\Node\Statement;

use Verse\Node\Concerns\CanExport;
use Verse\Node\Declaration;
use Verse\Node\Expression\Identifier;
use Verse\Node\Parameter;
use Verse\Node\Type;

final class FunctionDeclaration implements Declaration
{
    use CanExport;

    public private(set) ?Type $returnType = null;

    /** @param list<Parameter> $parameters */
    public function __construct(
        public readonly Identifier $name,
        public readonly array $parameters,
        public readonly Block $body,
    ) {
        Parameter::assertValidList($parameters);
    }

    public function annotate(Type $returnType): self
    {
        return clone ($this, ['returnType' => $returnType]);
    }
}
