<?php

declare(strict_types=1);

use Verse\TsExpression;
use Verse\TsStatement;

it('prints what is returned, if anything', function () {
    expect(TsStatement::return(TsExpression::number(1)))->toPrint('return 1;')
        ->and(TsStatement::return())->toPrint('return;');
});
