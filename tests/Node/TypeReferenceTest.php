<?php

declare(strict_types=1);

use Verse\TsType;

it('rejects the name of a built-in type', function (string $name) {
    TsType::reference($name);
})->with(['object', 'string'])->throws(InvalidArgumentException::class);
