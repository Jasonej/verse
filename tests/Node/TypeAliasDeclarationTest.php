<?php

declare(strict_types=1);

use Verse\TsStatement;
use Verse\TsType;

it('rejects the name of a built-in type', function (string $name) {
    TsStatement::type($name, TsType::string());
})->with(['any', 'never', 'number', 'object', 'string', 'undefined'])
    ->throws(InvalidArgumentException::class);
