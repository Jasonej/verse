<?php

declare(strict_types=1);

use Verse\TsExpression;

it('accepts a negative number', function () {
    expect(TsExpression::asConst(TsExpression::number(-1)))->toPrint('-1 as const');
});

it('rejects what TypeScript cannot assert as const', function () {
    TsExpression::asConst(TsExpression::identifier('status'));
})->throws(InvalidArgumentException::class);
