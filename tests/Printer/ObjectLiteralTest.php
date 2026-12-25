<?php

declare(strict_types=1);

use Verse\TsExpression;

it('prints an empty object on one line', function () {
    expect(TsExpression::object())->toPrint('{}');
});

it('prints one property per line, indenting nested objects', function () {
    expect(TsExpression::object(
        TsExpression::property('outer', TsExpression::object(
            TsExpression::property('inner', TsExpression::string('a')),
        )),
        TsExpression::property('empty', TsExpression::object()),
    ))->toPrint(<<<'TS'
    {
        outer: {
            inner: 'a',
        },
        empty: {},
    }
    TS);
});

it('leaves a key bare when TypeScript allows it', function (string $name) {
    expect(TsExpression::object(TsExpression::property($name, TsExpression::string('a'))))
        ->toPrint("{\n    {$name}: 'a',\n}");
})->with(['draft', 'Draft', 'class', '_id', '$ref']);

it('quotes a key when TypeScript requires it', function (string $name, string $key) {
    expect(TsExpression::object(TsExpression::property($name, TsExpression::string('a'))))
        ->toPrint("{\n    {$key}: 'a',\n}");
})->with([
    'hyphen' => ['in-review', "'in-review'"],
    'space' => ['in review', "'in review'"],
    'leading digit' => ['1st', "'1st'"],
    'number' => ['1', "'1'"],
    'empty' => ['', "''"],
    'quote' => ["it's", "'it\\'s'"],
]);

it('quotes every key of an object when one needs it, but not nested objects', function () {
    expect(TsExpression::object(
        TsExpression::property('plain', TsExpression::object(
            TsExpression::property('inner', TsExpression::string('a')),
        )),
        TsExpression::property('in-review', TsExpression::string('b')),
    ))->toPrint(<<<'TS'
    {
        'plain': {
            inner: 'a',
        },
        'in-review': 'b',
    }
    TS);
});

it('computes a __proto__ key so that it stays a property', function () {
    expect(TsExpression::object(TsExpression::property('__proto__', TsExpression::string('a'))))
        ->toPrint("{\n    ['__proto__']: 'a',\n}");
});
