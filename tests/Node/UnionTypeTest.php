<?php

declare(strict_types=1);

use Verse\TsType;

it('rejects an empty union', function () {
    TsType::union();
})->throws(InvalidArgumentException::class);
