<?php

declare(strict_types=1);

use Verse\TsType;

it('rejects two properties with the same name', function () {
    TsType::typeLiteral(TsType::property('id', TsType::number()), TsType::property('id', TsType::string()));
})->throws(InvalidArgumentException::class);
