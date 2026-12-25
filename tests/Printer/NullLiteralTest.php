<?php

declare(strict_types=1);

use Verse\TsExpression;

it('prints null', function () {
    expect(TsExpression::null())->toPrint('null');
});
