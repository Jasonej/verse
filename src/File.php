<?php

declare(strict_types=1);

namespace Verse;

use InvalidArgumentException;
use Verse\Node\Declaration;
use Verse\Node\Statement;
use Verse\Node\Statement\Block;
use Verse\Node\Statement\IfStatement;
use Verse\Node\Statement\ReturnStatement;

final class File
{
    /** @var list<non-empty-list<Statement>> */
    private array $groups = [];

    public function add(Statement ...$statements): self
    {
        foreach ($statements as $statement) {
            if ($this->returns($statement)) {
                throw new InvalidArgumentException('A file cannot return. `return` belongs inside a function.');
            }
        }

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

    /** Whether a `return` is reached without passing into a function. */
    private function returns(?Statement $statement): bool
    {
        return match (true) {
            $statement instanceof Block => array_any(
                $statement->statements,
                fn(Statement $nested): bool => $this->returns($nested),
            ),
            $statement instanceof IfStatement => $this->returns($statement->thenStatement)
                || $this->returns($statement->elseStatement),
            default => $statement instanceof ReturnStatement,
        };
    }
}
