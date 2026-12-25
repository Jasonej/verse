<?php

declare(strict_types=1);

use Verse\TsType;

it('prints a literal type', function (string|int|float|bool $value, string $source) {
    expect(TsType::literal($value))->toPrint($source);
})->with([
    'boolean' => [false, 'false'],
    'negative number' => [-1, '-1'],
    'number' => [1.5, '1.5'],
    'string' => ['draft', "'draft'"],
]);

it('prints the null type', function () {
    expect(TsType::null())->toPrint('null');
});
