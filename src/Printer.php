<?php

declare(strict_types=1);

namespace Verse;

use InvalidArgumentException;
use Verse\Node\Expression;
use Verse\Node\Expression\BooleanLiteral;
use Verse\Node\Expression\Identifier;
use Verse\Node\Expression\NullLiteral;
use Verse\Node\Expression\ObjectLiteral;
use Verse\Node\Expression\StringLiteral;
use Verse\Node\Modifiable;
use Verse\Node\Modifier;
use Verse\Node\ObjectElement;
use Verse\Node\ObjectElement\PropertyAssignment;
use Verse\Node\Statement;
use Verse\Node\Statement\VariableStatement;

final class Printer
{
    private const string INDENT = '    ';

    public function expression(Expression $expression): string
    {
        return $this->printExpression($expression);
    }

    public function statement(Statement $statement): string
    {
        return match (true) {
            $statement instanceof VariableStatement => $this->variable($statement),
            default => throw new InvalidArgumentException('Cannot print '.$statement::class),
        };
    }

    private function element(ObjectElement $element, bool $quoteKeys, int $depth): string
    {
        return match (true) {
            $element instanceof PropertyAssignment => $this->key($element->name, $quoteKeys)
                .': '.$this->printExpression($element->value, $depth),
            default => throw new InvalidArgumentException('Cannot print '.$element::class),
        };
    }

    private function key(string $name, bool $quoted): string
    {
        // Written plainly or quoted, this key sets the prototype; only the computed form adds a property.
        if ($name === '__proto__') {
            return "[{$this->string($name)}]";
        }

        return $quoted ? $this->string($name) : $name;
    }

    private function modifiers(Modifiable $node): string
    {
        return implode('', array_map(fn(Modifier $modifier): string => $modifier->value.' ', $node->modifiers));
    }

    private function object(ObjectLiteral $object, int $depth): string
    {
        if ($object->elements === []) {
            return '{}';
        }

        $quoteKeys = array_any(
            $object->elements,
            fn(ObjectElement $element): bool => $element instanceof PropertyAssignment
                && !Identifier::isIdentifierName($element->name),
        );

        $indent = str_repeat(self::INDENT, $depth + 1);

        $lines = array_map(
            fn(ObjectElement $element): string => $indent.$this->element($element, $quoteKeys, $depth + 1).",\n",
            $object->elements,
        );

        return "{\n".implode('', $lines).str_repeat(self::INDENT, $depth).'}';
    }

    private function printExpression(Expression $expression, int $depth = 0): string
    {
        return match (true) {
            $expression instanceof BooleanLiteral => $expression->value ? 'true' : 'false',
            $expression instanceof Identifier => $expression->name,
            $expression instanceof NullLiteral => 'null',
            $expression instanceof ObjectLiteral => $this->object($expression, $depth),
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
        $value = $statement->value === null ? '' : " = {$this->printExpression($statement->value)}";

        return $this->modifiers($statement)."{$statement->kind->value} {$this->printExpression($statement->name)}{$value};";
    }
}
