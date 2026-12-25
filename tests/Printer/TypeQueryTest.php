<?php

declare(strict_types=1);

use Verse\TsType;

it('prints the type of a value', function () {
    expect(TsType::typeof('status'))->toPrint('typeof status');
});
