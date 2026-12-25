<?php

declare(strict_types=1);

use Verse\TsType;

it('prints the name it refers to', function () {
    expect(TsType::reference('Status'))->toPrint('Status');
});
