<?php

declare(strict_types=1);

use Verse\TsExpression;

it('prints a number without changing its value', function (int|float $value, string $source) {
    expect(TsExpression::number($value))->toPrint($source);
})->with([
    'integer' => [42, '42'],
    'zero' => [0, '0'],
    'decimal' => [1.5, '1.5'],
    'whole float' => [1.0, '1'],
    'every digit of a float' => [0.1 + 0.2, '0.30000000000000004'],
    'large exponent' => [1e25, '1e25'],
    'small exponent' => [1.5e-7, '1.5e-7'],
    'largest safe integer' => [9007199254740991, '9007199254740991'],
    'negative' => [-1, '-1'],
    'negative zero' => [-0.0, '-0'],
    'smallest safe integer' => [-9007199254740991, '-9007199254740991'],
]);
