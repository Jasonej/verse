<?php

declare(strict_types=1);

use Verse\TsParameter;
use Verse\TsType;

it('rejects a required parameter after an optional one', function () {
    TsType::function([TsParameter::named('a')->optional(), TsParameter::named('b')], TsType::void());
})->throws(InvalidArgumentException::class);

it('rejects two parameters with the same name', function () {
    TsType::function([TsParameter::named('a'), TsParameter::named('a')], TsType::void());
})->throws(InvalidArgumentException::class);
