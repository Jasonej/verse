<?php

declare(strict_types=1);

use Verse\TsExpression;

it('prints a string', function (string $value, string $source) {
    expect(TsExpression::string($value))->toPrint($source);
})->with([
    'plain' => ['draft', "'draft'"],
    'single quote' => ["it's", "'it\\'s'"],
    'double quote' => ['say "hi"', "'say \"hi\"'"],
    'backslash' => ['a\\b', "'a\\\\b'"],
    'line breaks and tabs' => ["a\nb\rc\td", "'a\\nb\\rc\\td'"],
]);
