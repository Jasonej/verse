<?php

declare(strict_types=1);

namespace Verse;

use InvalidArgumentException;
use Verse\Node\Expression;
use Verse\Node\Expression\ArrayLiteral;
use Verse\Node\Expression\ArrowFunction;
use Verse\Node\Expression\BinaryExpression;
use Verse\Node\Expression\BooleanLiteral;
use Verse\Node\Expression\CallExpression;
use Verse\Node\Expression\ConstAssertion;
use Verse\Node\Expression\Identifier;
use Verse\Node\Expression\ImportedIdentifier;
use Verse\Node\Expression\NullLiteral;
use Verse\Node\Expression\NumericLiteral;
use Verse\Node\Expression\ObjectLiteral;
use Verse\Node\Expression\ParenthesizedExpression;
use Verse\Node\Expression\PrefixUnaryExpression;
use Verse\Node\Expression\PropertyAccessExpression;
use Verse\Node\Expression\StringLiteral;
use Verse\Node\Expression\TypeOfExpression;
use Verse\Node\Modifiable;
use Verse\Node\Modifier;
use Verse\Node\ObjectElement;
use Verse\Node\ObjectElement\PropertyAssignment;
use Verse\Node\Parameter;
use Verse\Node\Statement;
use Verse\Node\Statement\Block;
use Verse\Node\Statement\ExpressionStatement;
use Verse\Node\Statement\FunctionDeclaration;
use Verse\Node\Statement\IfStatement;
use Verse\Node\Statement\InterfaceDeclaration;
use Verse\Node\Statement\ReturnStatement;
use Verse\Node\Statement\TypeAliasDeclaration;
use Verse\Node\Statement\VariableStatement;
use Verse\Node\Type;
use Verse\Node\Type\ArrayType;
use Verse\Node\Type\FunctionType;
use Verse\Node\Type\IndexedAccessType;
use Verse\Node\Type\KeywordType;
use Verse\Node\Type\LiteralType;
use Verse\Node\Type\ParenthesizedType;
use Verse\Node\Type\QualifiedName;
use Verse\Node\Type\TypeLiteral;
use Verse\Node\Type\TypeOperator;
use Verse\Node\Type\TypeQuery;
use Verse\Node\Type\TypeReference;
use Verse\Node\Type\UnionType;
use Verse\Node\TypeElement;
use Verse\Node\TypeElement\PropertySignature;

final class Printer
{
    private const string INDENT = '    ';

    public function __construct(private readonly Imports $imports = new Imports) {}

    public function expression(Expression $expression): string
    {
        return $this->printExpression($expression);
    }

    public function imports(): string
    {
        return implode('', array_map($this->import(...), $this->imports->byPath()));
    }

    public function statement(Statement $statement): string
    {
        return $this->printStatement($statement);
    }

    public function type(Type $type): string
    {
        return $this->printType($type);
    }

    private function array(ArrayLiteral $array, int $depth): string
    {
        $elements = array_map(
            fn(Expression $element): string => $this->printExpression($element, $depth + 1),
            $array->elements,
        );

        $fitsOneLine = array_all($elements, fn(string $element): bool => !str_contains($element, "\n"));

        if ($fitsOneLine) {
            return '['.implode(', ', $elements).']';
        }

        $indent = str_repeat(self::INDENT, $depth + 1);

        $lines = array_map(fn(string $element): string => "{$indent}{$element},\n", $elements);

        return "[\n".implode('', $lines).str_repeat(self::INDENT, $depth).']';
    }

    private function arrowFunction(ArrowFunction $function, int $depth): string
    {
        $returnType = $function->returnType === null ? '' : ": {$this->printType($function->returnType, $depth)}";

        return $this->parameters($function->parameters, $depth).$returnType
            .' => '.($function->body instanceof Block
                ? $this->block($function->body, $depth)
                : $this->printExpression($function->body, $depth));
    }

    private function binary(BinaryExpression $binary, int $depth): string
    {
        $left = $this->printExpression($binary->left, $depth);
        $right = $this->printExpression($binary->right, $depth);

        return "{$left} {$binary->operator->value} {$right}";
    }

    private function block(Block $block, int $depth): string
    {
        if ($block->statements === []) {
            return '{}';
        }

        $indent = str_repeat(self::INDENT, $depth + 1);

        $lines = array_map(
            fn(Statement $statement): string => $indent.$this->printStatement($statement, $depth + 1)."\n",
            $block->statements,
        );

        return "{\n".implode('', $lines).str_repeat(self::INDENT, $depth).'}';
    }

    private function call(CallExpression $call, int $depth): string
    {
        $arguments = array_map(
            fn(Expression $argument): string => $this->printExpression($argument, $depth),
            $call->arguments,
        );

        return "{$this->printExpression($call->expression, $depth)}(".implode(', ', $arguments).')';
    }

    private function element(ObjectElement $element, bool $quoteKeys, int $depth): string
    {
        return match (true) {
            $element instanceof PropertyAssignment => $this->key($element->name, $quoteKeys)
                .': '.$this->printExpression($element->value, $depth),
            default => throw new InvalidArgumentException('Cannot print '.$element::class),
        };
    }

    private function functionDeclaration(FunctionDeclaration $declaration, int $depth): string
    {
        $returnType = $declaration->returnType === null ? '' : ": {$this->printType($declaration->returnType, $depth)}";

        return $this->modifiers($declaration)."function {$declaration->name->name}"
            .$this->parameters($declaration->parameters, $depth)
            ."{$returnType} {$this->block($declaration->body, $depth)}";
    }

    private function ifStatement(IfStatement $statement, int $depth): string
    {
        $printed = "if ({$this->printExpression($statement->expression, $depth)}) "
            .$this->block($statement->thenStatement, $depth);

        return match (true) {
            $statement->elseStatement === null => $printed,
            $statement->elseStatement instanceof Block => "{$printed} else {$this->block($statement->elseStatement, $depth)}",
            default => "{$printed} else {$this->ifStatement($statement->elseStatement, $depth)}",
        };
    }

    /** @param non-empty-list<array{from: string, name: string, local: string, typeOnly: bool}> $bindings */
    private function import(array $bindings): string
    {
        $typeOnly = array_all($bindings, fn(array $binding): bool => $binding['typeOnly']);

        $specifiers = array_map(
            function (array $binding) use ($typeOnly): string {
                $inline = $binding['typeOnly'] && !$typeOnly ? 'type ' : '';
                $rename = $binding['name'] === $binding['local'] ? '' : " as {$binding['local']}";

                return $inline.$binding['name'].$rename;
            },
            $bindings,
        );

        $keyword = $typeOnly ? 'import type' : 'import';

        return "{$keyword} { ".implode(', ', $specifiers)." } from {$this->string($bindings[0]['from'])};\n";
    }

    private function interface(InterfaceDeclaration $declaration, int $depth): string
    {
        $heritage = array_map(
            fn(TypeReference $type): string => $this->typeReference($type, $depth),
            $declaration->heritage,
        );
        $extends = $heritage === [] ? '' : ' extends '.implode(', ', $heritage);

        return $this->modifiers($declaration)
            ."interface {$declaration->name->name}{$extends} {$this->members($declaration->members, $depth)}";
    }

    private function key(string $name, bool $quoted): string
    {
        if ($name === '__proto__') {
            return "[{$this->string($name)}]";
        }

        return $quoted ? $this->string($name) : $name;
    }

    /** @param list<TypeElement> $members */
    private function members(array $members, int $depth): string
    {
        if ($members === []) {
            return '{}';
        }

        $quoteKeys = array_any(
            $members,
            fn(TypeElement $member): bool => $member instanceof PropertySignature
                && !Identifier::isIdentifierName($member->name),
        );

        $indent = str_repeat(self::INDENT, $depth + 1);

        $lines = array_map(
            fn(TypeElement $member): string => $indent.$this->typeElement($member, $quoteKeys, $depth + 1).";\n",
            $members,
        );

        return "{\n".implode('', $lines).str_repeat(self::INDENT, $depth).'}';
    }

    private function modifiers(Modifiable $node): string
    {
        return implode('', array_map(fn(Modifier $modifier): string => $modifier->value.' ', $node->modifiers));
    }

    private function name(Identifier|ImportedIdentifier|QualifiedName $name, bool $typeOnly): string
    {
        if ($name instanceof QualifiedName) {
            return "{$this->name($name->left, $typeOnly)}.{$name->right}";
        }

        if ($name instanceof Identifier) {
            return $name->name;
        }

        $this->imports->add($name, $typeOnly);

        return $name->local->name;
    }

    private function number(NumericLiteral $number): string
    {
        return str_replace(['.0e', 'e+'], 'e', (string) json_encode($number->value));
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

    /** @param list<Parameter> $parameters */
    private function parameters(array $parameters, int $depth): string
    {
        $printed = array_map(
            function (Parameter $parameter) use ($depth): string {
                $optional = $parameter->optional ? '?' : '';
                $type = $parameter->type === null ? '' : ": {$this->printType($parameter->type, $depth)}";

                return $parameter->name->name.$optional.$type;
            },
            $parameters,
        );

        return '('.implode(', ', $printed).')';
    }

    private function prefixUnary(PrefixUnaryExpression $expression, int $depth): string
    {
        return $expression->operator->value.$this->printExpression($expression->operand, $depth);
    }

    private function printExpression(Expression $expression, int $depth = 0): string
    {
        return match (true) {
            $expression instanceof ArrayLiteral => $this->array($expression, $depth),
            $expression instanceof ArrowFunction => $this->arrowFunction($expression, $depth),
            $expression instanceof BinaryExpression => $this->binary($expression, $depth),
            $expression instanceof BooleanLiteral => $expression->value ? 'true' : 'false',
            $expression instanceof CallExpression => $this->call($expression, $depth),
            $expression instanceof ConstAssertion => "{$this->printExpression($expression->expression, $depth)} as const",
            $expression instanceof Identifier => $expression->name,
            $expression instanceof ImportedIdentifier => $this->name($expression, typeOnly: false),
            $expression instanceof NullLiteral => 'null',
            $expression instanceof NumericLiteral => $this->number($expression),
            $expression instanceof ObjectLiteral => $this->object($expression, $depth),
            $expression instanceof ParenthesizedExpression => "({$this->printExpression($expression->expression, $depth)})",
            $expression instanceof PrefixUnaryExpression => $this->prefixUnary($expression, $depth),
            $expression instanceof PropertyAccessExpression => "{$this->printExpression($expression->expression, $depth)}.{$expression->name}",
            $expression instanceof StringLiteral => $this->string($expression->value),
            $expression instanceof TypeOfExpression => "typeof {$this->printExpression($expression->expression, $depth)}",
            default => throw new InvalidArgumentException('Cannot print '.$expression::class),
        };
    }

    private function printStatement(Statement $statement, int $depth = 0): string
    {
        return match (true) {
            $statement instanceof Block => $this->block($statement, $depth),
            $statement instanceof ExpressionStatement => "{$this->printExpression($statement->expression, $depth)};",
            $statement instanceof FunctionDeclaration => $this->functionDeclaration($statement, $depth),
            $statement instanceof IfStatement => $this->ifStatement($statement, $depth),
            $statement instanceof InterfaceDeclaration => $this->interface($statement, $depth),
            $statement instanceof ReturnStatement => $this->returnStatement($statement, $depth),
            $statement instanceof TypeAliasDeclaration => $this->typeAlias($statement, $depth),
            $statement instanceof VariableStatement => $this->variable($statement, $depth),
            default => throw new InvalidArgumentException('Cannot print '.$statement::class),
        };
    }

    private function printType(Type $type, int $depth = 0): string
    {
        return match (true) {
            $type instanceof ArrayType => "{$this->printType($type->elementType, $depth)}[]",
            $type instanceof FunctionType => "{$this->parameters($type->parameters, $depth)} => {$this->printType($type->returnType, $depth)}",
            $type instanceof IndexedAccessType => "{$this->printType($type->objectType, $depth)}[{$this->printType($type->indexType, $depth)}]",
            $type instanceof KeywordType => $type->keyword->value,
            $type instanceof LiteralType => $this->printExpression($type->literal),
            $type instanceof ParenthesizedType => "({$this->printType($type->type, $depth)})",
            $type instanceof TypeLiteral => $this->typeLiteral($type, $depth),
            $type instanceof TypeOperator => "{$type->operator->value} {$this->printType($type->type, $depth)}",
            $type instanceof TypeQuery => "typeof {$this->name($type->name, typeOnly: true)}",
            $type instanceof TypeReference => $this->typeReference($type, $depth),
            $type instanceof UnionType => $this->union($type, $depth),
            default => throw new InvalidArgumentException('Cannot print '.$type::class),
        };
    }

    private function returnStatement(ReturnStatement $statement, int $depth): string
    {
        return $statement->expression === null ? 'return;' : "return {$this->printExpression($statement->expression, $depth)};";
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

    private function typeAlias(TypeAliasDeclaration $declaration, int $depth): string
    {
        $name = $this->printExpression($declaration->name);

        return $this->modifiers($declaration)."type {$name} = {$this->printType($declaration->type, $depth)};";
    }

    private function typeElement(TypeElement $element, bool $quoteKeys, int $depth): string
    {
        return match (true) {
            $element instanceof PropertySignature => $this->key($element->name, $quoteKeys)
                .($element->optional ? '?' : '').': '.$this->printType($element->type, $depth),
            default => throw new InvalidArgumentException('Cannot print '.$element::class),
        };
    }

    private function typeLiteral(TypeLiteral $literal, int $depth): string
    {
        return $this->members($literal->members, $depth);
    }

    private function typeReference(TypeReference $reference, int $depth): string
    {
        $name = $this->name($reference->name, typeOnly: true);

        if ($reference->typeArguments === []) {
            return $name;
        }

        $typeArguments = array_map(
            fn(Type $type): string => $this->printType($type, $depth),
            $reference->typeArguments,
        );

        return "{$name}<".implode(', ', $typeArguments).'>';
    }

    private function union(UnionType $union, int $depth): string
    {
        return implode(' | ', array_map(fn(Type $type): string => $this->printType($type, $depth), $union->types));
    }

    private function variable(VariableStatement $statement, int $depth): string
    {
        $type = $statement->type === null ? '' : ": {$this->printType($statement->type, $depth)}";
        $value = $statement->value === null ? '' : " = {$this->printExpression($statement->value, $depth)}";

        return $this->modifiers($statement)."{$statement->kind->value} {$this->printExpression($statement->name)}{$type}{$value};";
    }
}
