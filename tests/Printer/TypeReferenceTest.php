<?php

declare(strict_types=1);

use Verse\TsType;

it('prints the name it refers to', function () {
    expect(TsType::reference('Status'))->toPrint('Status');
});

it('prints a dotted name', function () {
    expect(TsType::reference(['z', 'core', 'SomeType']))->toPrint('z.core.SomeType');
});

it('prints type arguments', function () {
    $record = TsType::reference('Record')->withTypeArguments(TsType::string(), TsType::number());

    expect($record)->toPrint('Record<string, number>');
});

it('gives type arguments to a copy', function () {
    $list = TsType::reference('Array');

    expect($list->withTypeArguments(TsType::string()))->toPrint('Array<string>')
        ->and($list)->toPrint('Array');
});
