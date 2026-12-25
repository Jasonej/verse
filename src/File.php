<?php

declare(strict_types=1);

namespace Verse;

use Verse\Node\Statement;

final class File
{
    /** @var list<non-empty-list<Statement>> */
    private array $groups = [];

    public function add(Statement ...$statements): self
    {
        if ($statements !== []) {
            $this->groups[] = array_values($statements);
        }

        return $this;
    }

    public function print(): string
    {
        $printer = new Printer;

        $groups = array_map(
            fn(array $group): string => implode('', array_map(
                fn(Statement $statement): string => $printer->statement($statement)."\n",
                $group,
            )),
            $this->groups,
        );

        return implode("\n", $groups);
    }
}
