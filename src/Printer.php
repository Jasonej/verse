<?php

declare(strict_types=1);

namespace Verse;

use InvalidArgumentException;
use Verse\Node\Expression;
use Verse\Node\Expression\Identifier;
use Verse\Node\Expression\StringLiteral;
use Verse\Node\Statement;
use Verse\Node\Statement\VariableStatement;

final class Printer
{
    public function statement(Statement $statement): string
    {
        return match (true) {
            $statement instanceof VariableStatement => $this->variable($statement),
            default => throw new InvalidArgumentException('Cannot print '.$statement::class),
        };
    }

    public function expression(Expression $expression): string
    {
        return match (true) {
            $expression instanceof Identifier => $expression->name,
            $expression instanceof StringLiteral => $this->string($expression->value),
            default => throw new InvalidArgumentException('Cannot print '.$expression::class),
        };
    }

    private function string(string $value): string
    {
        $escaped = strtr($value, [
            '\\' => '\\\\',
            "'" => "\\'",
            "\n" => '\\n',
            "\r" => '\\r',
            "\t" => '\\t',
        ]);

        return "'{$escaped}'";
    }

    private function variable(VariableStatement $statement): string
    {
        $value = $statement->value === null ? '' : " = {$this->expression($statement->value)}";

        return "{$statement->kind->value} {$this->expression($statement->name)}{$value};";
    }
}
