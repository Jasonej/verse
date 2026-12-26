<?php

declare(strict_types=1);

use Verse\TsStatement;
use Verse\TsType;

it('rejects the name of a built-in type', function () {
    TsStatement::interface('string');
})->throws(InvalidArgumentException::class);

it('rejects two properties with the same name', function () {
    TsStatement::interface('Post', TsType::property('id', TsType::number()), TsType::property('id', TsType::string()));
})->throws(InvalidArgumentException::class);
