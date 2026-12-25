<?php

declare(strict_types=1);

use Verse\TsType;

it('rejects a rename of something that is not imported', function () {
    TsType::reference('Status', as: 'UserStatus');
})->throws(InvalidArgumentException::class);

it('rejects an empty path', function () {
    TsType::reference('Status', from: '');
})->throws(InvalidArgumentException::class);
