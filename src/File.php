<?php

declare(strict_types=1);

namespace Verse;

use InvalidArgumentException;
use Verse\Node\Declaration;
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
        $imports = new Imports;
        $printer = new Printer($imports);

        $groups = array_map(
            fn(array $group): string => implode('', array_map(
                fn(Statement $statement): string => $printer->statement($statement)."\n",
                $group,
            )),
            $this->groups,
        );

        $body = implode("\n", $groups);

        $this->assertNoDeclarationClashes($imports);

        $header = $printer->imports();

        return $header === '' ? $body : "{$header}\n{$body}";
    }

    private function assertNoDeclarationClashes(Imports $imports): void
    {
        foreach (array_merge(...$this->groups) as $statement) {
            if ($statement instanceof Declaration && $imports->has($statement->name->name)) {
                throw new InvalidArgumentException("'{$statement->name->name}' is both imported and declared. Rename the import with `as:`.");
            }
        }
    }
}
