<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use InvalidArgumentException;
use Verse\Node\Concerns\CanChain;
use Verse\Node\Expression;

final readonly class ImportedIdentifier implements Expression
{
    use CanChain;

    public function __construct(
        public Identifier $local,
        public string $from,
        public Identifier $exported,
    ) {
        if ($from === '') {
            throw new InvalidArgumentException('An import needs a path to import from.');
        }
    }

    public static function for(string $name, ?string $from, ?string $as): Identifier|self
    {
        $local = new Identifier($as ?? $name);

        if ($from !== null) {
            return new self($local, $from, new Identifier($name));
        }

        if ($as !== null) {
            throw new InvalidArgumentException("'{$name}' can only be renamed when it is imported.");
        }

        return $local;
    }

    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Primary;
    }
}
