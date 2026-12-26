<?php

declare(strict_types=1);

use Verse\TsExpression;

it('prints a call with its arguments', function () {
    $max = TsExpression::identifier('Math')->propertyAccess('max');

    expect($max->call(TsExpression::number(1), TsExpression::number(2)))->toPrint('Math.max(1, 2)');
});

it('prints a chain of calls', function () {
    $string = TsExpression::identifier('z')->propertyAccess('string')->call();

    expect($string->propertyAccess('nullable')->call())->toPrint('z.string().nullable()');
});

it('keeps an object argument against the parentheses, at the depth of the call', function () {
    $call = TsExpression::identifier('parse')->call(TsExpression::object(
        TsExpression::property('id', TsExpression::number(1)),
    ));

    expect(TsExpression::object(TsExpression::property('post', $call)))
        ->toPrint("{\n    post: parse({\n        id: 1,\n    }),\n}");
});
