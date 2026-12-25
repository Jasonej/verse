<?php

declare(strict_types=1);

use Verse\Node\Expression\NumericLiteral;
use Verse\TsExpression;

it('rejects a number TypeScript cannot hold as written', function (int|float $value) {
    TsExpression::number($value);
})->with([
    'not a number' => NAN,
    'infinity' => INF,
    'negative infinity' => -INF,
    'too large' => 9007199254740992,
    'too small' => -9007199254740992,
    'smallest PHP integer' => PHP_INT_MIN,
])->throws(InvalidArgumentException::class);

it('rejects a negative literal', function (int|float $value) {
    new NumericLiteral($value);
})->with([-1, -0.0])->throws(InvalidArgumentException::class);
