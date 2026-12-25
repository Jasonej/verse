<?php

declare(strict_types=1);

use Verse\TsExpression;

it('prints an empty array', function () {
    expect(TsExpression::array())->toPrint('[]');
});

it('keeps elements on one line when each fits on one', function () {
    expect(TsExpression::array(
        TsExpression::number(1),
        TsExpression::array(TsExpression::number(2)),
        TsExpression::object(),
    ))->toPrint('[1, [2], {}]');
});

it('puts every element on its own line when one spans several', function () {
    expect(TsExpression::array(
        TsExpression::string('a'),
        TsExpression::object(TsExpression::property('b', TsExpression::number(1))),
    ))->toPrint(<<<'TS'
    [
        'a',
        {
            b: 1,
        },
    ]
    TS);
});

it('indents an array inside an object', function () {
    expect(TsExpression::object(
        TsExpression::property('list', TsExpression::array(
            TsExpression::object(TsExpression::property('b', TsExpression::number(1))),
        )),
    ))->toPrint(<<<'TS'
    {
        list: [
            {
                b: 1,
            },
        ],
    }
    TS);
});
