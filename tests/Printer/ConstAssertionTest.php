<?php

declare(strict_types=1);

use Verse\TsExpression;

it('prints `as const` after the expression', function () {
    $statuses = TsExpression::array(TsExpression::string('draft'));

    expect(TsExpression::asConst($statuses))->toPrint("['draft'] as const");
});

it('is parenthesized where something binds to it', function () {
    $assertion = TsExpression::asConst(TsExpression::array());

    expect($assertion->propertyAccess('length'))->toPrint('([] as const).length');
});
