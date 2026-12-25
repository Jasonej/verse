<?php

declare(strict_types=1);

use Verse\Node\Expression\ParenthesizedExpression;
use Verse\Node\Expression\PrefixOperator;
use Verse\Node\Expression\PrefixUnaryExpression;
use Verse\TsExpression;

it('takes a literal operand as it is', function () {
    $literal = TsExpression::number(1);

    expect(new PrefixUnaryExpression(PrefixOperator::Minus, $literal)->operand)->toBe($literal);
});

it('parenthesizes a minus applied to a minus', function () {
    expect(new PrefixUnaryExpression(PrefixOperator::Minus, TsExpression::number(-1))->operand)
        ->toBeInstanceOf(ParenthesizedExpression::class);
});
