<?php

declare(strict_types=1);

namespace Verse;

use Verse\Node\Expression;
use Verse\Node\Statement\TypeAliasDeclaration;
use Verse\Node\Statement\VariableKind;
use Verse\Node\Statement\VariableStatement;
use Verse\Node\Type;

final class TsStatement
{
    public static function const(string $name, Expression $value): VariableStatement
    {
        return new VariableStatement(VariableKind::Const, TsExpression::identifier($name), $value);
    }

    public static function let(string $name, ?Expression $value = null): VariableStatement
    {
        return new VariableStatement(VariableKind::Let, TsExpression::identifier($name), $value);
    }

    public static function type(string $name, Type $type): TypeAliasDeclaration
    {
        return new TypeAliasDeclaration(TsExpression::identifier($name), $type);
    }

    public static function var(string $name, ?Expression $value = null): VariableStatement
    {
        return new VariableStatement(VariableKind::Var, TsExpression::identifier($name), $value);
    }
}
