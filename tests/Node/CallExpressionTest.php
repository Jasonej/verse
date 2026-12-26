<?php

declare(strict_types=1);

use Verse\TsExpression;

it('owns the parentheses a negated callee needs', function () {
    expect(TsExpression::number(-1)->call())->toPrint('(-1)()');
});
