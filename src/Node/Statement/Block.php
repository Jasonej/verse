<?php

declare(strict_types=1);

namespace Verse\Node\Statement;

use InvalidArgumentException;
use Verse\Node\Modifiable;
use Verse\Node\Modifier;
use Verse\Node\Statement;

final readonly class Block implements Statement
{
    /** @var list<Statement> */
    public array $statements;

    public function __construct(Statement ...$statements)
    {
        foreach ($statements as $statement) {
            if ($statement instanceof Modifiable && in_array(Modifier::Export, $statement->modifiers, true)) {
                throw new InvalidArgumentException('Nothing inside a block can be exported.');
            }
        }

        $this->statements = array_values($statements);
    }
}
