<?php

declare(strict_types=1);

use Verse\TsExpression;
use Verse\TsStatement;

it('prints a name', function () {
    expect(TsExpression::identifier('status'))->toPrint('status');
});

it('can be the value of a const', function () {
    expect(TsStatement::const('current', TsExpression::identifier('status')))->toPrint('const current = status;');
});

it('prints undefined', function () {
    expect(TsExpression::undefined())->toPrint('undefined');
});
