<?php

declare(strict_types=1);

use Verse\TsExpression;

it('prints a boolean', function (bool $value, string $source) {
    expect(TsExpression::boolean($value))->toPrint($source);
})->with([
    'false' => [false, 'false'],
    'true' => [true, 'true'],
]);
