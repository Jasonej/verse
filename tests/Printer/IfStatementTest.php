<?php

declare(strict_types=1);

use Verse\TsExpression;
use Verse\TsStatement;

it('chains `else if` and `else`', function () {
    $is = fn(string $name) => TsExpression::identifier($name);
    $empty = TsStatement::block();

    $statement = TsStatement::if($is('a'), $empty, TsStatement::if($is('b'), $empty, TsStatement::block(
        TsStatement::return(),
    )));

    expect($statement)->toPrint("if (a) {} else if (b) {} else {\n    return;\n}");
});
