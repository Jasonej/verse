<?php

declare(strict_types=1);

use Verse\TsExpression;
use Verse\TsStatement;

it('accepts a valid name', function (string $name) {
    TsExpression::identifier($name);
})->with(['status', 'Status', '_status', '$status', 'status2', 'état'])
    ->throwsNoExceptions();

it('rejects an invalid name', function (string $name) {
    TsExpression::identifier($name);
})->with(['', 'my status', '1st', 'in-review', 'class', "status\n"])
    ->throws(InvalidArgumentException::class);

it('is checked when a const is declared', function () {
    TsStatement::const('my status', TsExpression::string('draft'));
})->throws(InvalidArgumentException::class);
