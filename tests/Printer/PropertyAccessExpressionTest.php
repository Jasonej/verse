<?php

declare(strict_types=1);

use Verse\TsExpression;

it('prints a property of an expression', function () {
    $z = TsExpression::identifier('z');

    expect($z->propertyAccess('coerce')->propertyAccess('number'))->toPrint('z.coerce.number');
});

it('allows a reserved word as the property', function () {
    expect(TsExpression::identifier('z')->propertyAccess('enum'))->toPrint('z.enum');
});

it('parenthesizes a number', function (int $number, string $source) {
    expect(TsExpression::number($number)->propertyAccess('toString'))->toPrint($source);
})->with([[1, '(1).toString'], [-1, '(-1).toString']]);
