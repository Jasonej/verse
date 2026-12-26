<?php

declare(strict_types=1);

use Verse\TsExpression;
use Verse\TsStatement;

it('ends the expression with a semicolon', function () {
    expect(TsStatement::expression(TsExpression::identifier('boot')->call()))->toPrint('boot();');
});

it('parenthesizes an expression that would open a block', function () {
    expect(TsStatement::expression(TsExpression::object()->propertyAccess('id')))->toPrint('({}.id);');
});
