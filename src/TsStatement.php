<?php

declare(strict_types=1);

namespace Verse;

use Verse\Node\Expression;
use Verse\Node\Expression\Identifier;
use Verse\Node\Statement\ExpressionStatement;
use Verse\Node\Statement\ReturnStatement;
use Verse\Node\Statement\TypeAliasDeclaration;
use Verse\Node\Statement\VariableKind;
use Verse\Node\Statement\VariableStatement;
use Verse\Node\Type;

final class TsStatement
{
    public static function const(string $name, Expression $value): VariableStatement
    {
        return new VariableStatement(VariableKind::Const, new Identifier($name), $value);
    }

    public static function expression(Expression $expression): ExpressionStatement
    {
        return new ExpressionStatement($expression);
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
