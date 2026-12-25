<?php

declare(strict_types=1);

use Verse\TsType;

it('prints a keyword type', function (string $keyword) {
    expect(TsType::$keyword())->toPrint($keyword);
})->with(['any', 'bigint', 'boolean', 'never', 'number', 'string', 'symbol', 'undefined', 'unknown', 'void']);
