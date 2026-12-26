<?php

declare(strict_types=1);

use Verse\TsParameter;
use Verse\TsType;

it('prints the parameters and the return type', function () {
    $function = TsType::function([
        TsParameter::named('id', TsType::number()),
        TsParameter::named('title', TsType::string())->optional(),
    ], TsType::void());

    expect($function)->toPrint('(id: number, title?: string) => void');
});

it('is parenthesized inside a union', function () {
    expect(TsType::union(TsType::function([], TsType::void()), TsType::null()))->toPrint('(() => void) | null');
});
