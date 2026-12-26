<?php

declare(strict_types=1);

namespace Verse\Node\Type;

use Verse\Node\Parameter;
use Verse\Node\Type;

final readonly class FunctionType implements Type
{
    /** @param list<Parameter> $parameters */
    public function __construct(
        public array $parameters,
        public Type $returnType,
    ) {
        Parameter::assertValidList($parameters);
    }

    public function precedence(): TypePrecedence
    {
        return TypePrecedence::Function;
    }
}
