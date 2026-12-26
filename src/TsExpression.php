<?php

declare(strict_types=1);

namespace Verse;

use Verse\Node\Expression;
use Verse\Node\Expression\ArrayLiteral;
use Verse\Node\Expression\ArrowFunction;
use Verse\Node\Expression\BinaryExpression;
use Verse\Node\Expression\BinaryOperator;
use Verse\Node\Expression\BooleanLiteral;
use Verse\Node\Expression\ConstAssertion;
use Verse\Node\Expression\Identifier;
use Verse\Node\Expression\ImportedIdentifier;
use Verse\Node\Expression\NullLiteral;
use Verse\Node\Expression\NumericLiteral;
use Verse\Node\Expression\ObjectLiteral;
use Verse\Node\Expression\PrefixOperator;
use Verse\Node\Expression\PrefixUnaryExpression;
use Verse\Node\Expression\StringLiteral;
use Verse\Node\Expression\TypeOfExpression;
use Verse\Node\ObjectElement;
use Verse\Node\ObjectElement\PropertyAssignment;
use Verse\Node\Parameter;
use Verse\Node\Statement\Block;

final class TsExpression
{
    public static function array(Expression ...$elements): ArrayLiteral
    {
        return new ArrayLiteral(...$elements);
    }

    /** @param list<Parameter> $parameters */
    public static function arrowFunction(array $parameters, Expression|Block $body): ArrowFunction
    {
        return new ArrowFunction($parameters, $body);
    }

    public static function asConst(Expression $expression): ConstAssertion
    {
        return new ConstAssertion($expression);
    }

    public static function binary(Expression $left, BinaryOperator $operator, Expression $right): BinaryExpression
    {
        return new BinaryExpression($left, $operator, $right);
    }

    public static function boolean(bool $value): BooleanLiteral
    {
        return new BooleanLiteral($value);
    }

    public static function identifier(string $name, ?string $from = null, ?string $as = null): Identifier|ImportedIdentifier
    {
        return ImportedIdentifier::for($name, $from, $as);
    }

    public static function null(): NullLiteral
    {
        return new NullLiteral;
    }

    public static function number(int|float $value): NumericLiteral|PrefixUnaryExpression
    {
        NumericLiteral::assertExact($value);

        if (NumericLiteral::isNegative($value)) {
            return new PrefixUnaryExpression(PrefixOperator::Minus, new NumericLiteral(-$value));
        }

        return new NumericLiteral($value);
    }

    public static function object(ObjectElement ...$elements): ObjectLiteral
    {
        return new ObjectLiteral(...$elements);
    }

    public static function prefixUnary(PrefixOperator $operator, Expression $operand): PrefixUnaryExpression
    {
        return new PrefixUnaryExpression($operator, $operand);
    }

    public static function property(string $name, Expression $value): PropertyAssignment
    {
        return new PropertyAssignment($name, $value);
    }

    public static function string(string $value): StringLiteral
    {
        return new StringLiteral($value);
    }

    public static function typeof(Expression $expression): TypeOfExpression
    {
        return new TypeOfExpression($expression);
    }

    public static function undefined(): Identifier
    {
        return new Identifier('undefined');
    }
}
