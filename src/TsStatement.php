<?php

declare(strict_types=1);

namespace Verse;

use Verse\Node\Expression;
use Verse\Node\Expression\Identifier;
use Verse\Node\Parameter;
use Verse\Node\Statement;
use Verse\Node\Statement\Block;
use Verse\Node\Statement\ExpressionStatement;
use Verse\Node\Statement\FunctionDeclaration;
use Verse\Node\Statement\IfStatement;
use Verse\Node\Statement\InterfaceDeclaration;
use Verse\Node\Statement\ReturnStatement;
use Verse\Node\Statement\TypeAliasDeclaration;
use Verse\Node\Statement\VariableKind;
use Verse\Node\Statement\VariableStatement;
use Verse\Node\Type;
use Verse\Node\TypeElement;

final class TsStatement
{
    public static function block(Statement ...$statements): Block
    {
        return new Block(...$statements);
    }

    public static function const(string $name, Expression $value): VariableStatement
    {
        return new VariableStatement(VariableKind::Const, new Identifier($name), $value);
    }

    public static function expression(Expression $expression): ExpressionStatement
    {
        return new ExpressionStatement($expression);
    }

    /** @param list<Parameter> $parameters */
    public static function function(string $name, array $parameters, Block $body): FunctionDeclaration
    {
        return new FunctionDeclaration(new Identifier($name), $parameters, $body);
    }

    public static function if(Expression $expression, Block $then, Block|IfStatement|null $else = null): IfStatement
    {
        return new IfStatement($expression, $then, $else);
    }

    public static function interface(string $name, TypeElement ...$members): InterfaceDeclaration
    {
        return new InterfaceDeclaration(new Identifier($name), ...$members);
    }

    public static function let(string $name, ?Expression $value = null): VariableStatement
    {
        return new VariableStatement(VariableKind::Let, new Identifier($name), $value);
    }

    public static function return(?Expression $expression = null): ReturnStatement
    {
        return new ReturnStatement($expression);
    }

    public static function type(string $name, Type $type): TypeAliasDeclaration
    {
        return new TypeAliasDeclaration(new Identifier($name), $type);
    }

    public static function var(string $name, ?Expression $value = null): VariableStatement
    {
        return new VariableStatement(VariableKind::Var, new Identifier($name), $value);
    }
}
