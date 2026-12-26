<?php

declare(strict_types=1);

use Verse\TsExpression;
use Verse\TsParameter;
use Verse\TsStatement;
use Verse\TsType;

it('prints the parameters and the body', function () {
    $function = TsExpression::arrowFunction([TsParameter::named('value')], TsExpression::identifier('value'));

    expect($function)->toPrint('(value) => value')
        ->and($function->annotate(TsType::string()))->toPrint('(value): string => value');
});

it('parenthesizes a body that would open a block', function () {
    $object = TsExpression::object();

    expect(TsExpression::arrowFunction([], $object))->toPrint('() => ({})')
        ->and(TsExpression::arrowFunction([], $object->propertyAccess('id')))->toPrint('() => ({}.id)');
});

it('is parenthesized when it is called', function () {
    expect(TsExpression::arrowFunction([], TsExpression::number(1))->call())->toPrint('(() => 1)()');
});

it('prints a block body', function () {
    $function = TsExpression::arrowFunction([], TsStatement::block(TsStatement::return()));

    expect($function)->toPrint("() => {\n    return;\n}");
});
