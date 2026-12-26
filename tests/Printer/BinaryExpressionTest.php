<?php

declare(strict_types=1);

use Verse\Node\Expression;
use Verse\Node\Expression\BinaryOperator;
use Verse\Node\Expression\PrefixOperator;
use Verse\TsExpression;

$binary = fn(Expression $left, BinaryOperator $operator, Expression $right): Expression => TsExpression::binary(
    $left,
    $operator,
    $right,
);

$name = fn(string $name): Expression => TsExpression::identifier($name);

it('parenthesizes only what would otherwise group differently', function (Expression $expression, string $source) {
    expect($expression)->toPrint($source);
})->with([
    'tighter on the right' => fn() => [
        $binary($name('a'), BinaryOperator::Plus, $binary($name('b'), BinaryOperator::Asterisk, $name('c'))),
        'a + b * c',
    ],
    'looser on the left' => fn() => [
        $binary($binary($name('a'), BinaryOperator::Plus, $name('b')), BinaryOperator::Asterisk, $name('c')),
        '(a + b) * c',
    ],
    'equal on the left' => fn() => [
        $binary($binary($name('a'), BinaryOperator::Minus, $name('b')), BinaryOperator::Minus, $name('c')),
        'a - b - c',
    ],
    'equal on the right' => fn() => [
        $binary($name('a'), BinaryOperator::Minus, $binary($name('b'), BinaryOperator::Minus, $name('c'))),
        'a - (b - c)',
    ],
    'exponent on the right' => fn() => [
        $binary($name('a'), BinaryOperator::AsteriskAsterisk, $binary($name('b'), BinaryOperator::AsteriskAsterisk, $name('c'))),
        'a ** b ** c',
    ],
    'exponent on the left' => fn() => [
        $binary($binary($name('a'), BinaryOperator::AsteriskAsterisk, $name('b')), BinaryOperator::AsteriskAsterisk, $name('c')),
        '(a ** b) ** c',
    ],
    'negative base' => fn() => [
        $binary(TsExpression::number(-2), BinaryOperator::AsteriskAsterisk, TsExpression::number(2)),
        '(-2) ** 2',
    ],
    'or inside coalesce' => fn() => [
        $binary($binary($name('a'), BinaryOperator::BarBar, $name('b')), BinaryOperator::QuestionQuestion, $name('c')),
        '(a || b) ?? c',
    ],
    'coalesce inside or' => fn() => [
        $binary($binary($name('a'), BinaryOperator::QuestionQuestion, $name('b')), BinaryOperator::BarBar, $name('c')),
        '(a ?? b) || c',
    ],
    'under a prefix operator' => fn() => [
        TsExpression::prefixUnary(PrefixOperator::Exclamation, $binary($name('a'), BinaryOperator::LessThan, $name('b'))),
        '!(a < b)',
    ],
]);
