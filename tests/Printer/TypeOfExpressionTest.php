<?php

declare(strict_types=1);

use Verse\TsExpression;

it('prints `typeof` before the value', function () {
    expect(TsExpression::typeof(TsExpression::identifier('value')))->toPrint('typeof value');
});
