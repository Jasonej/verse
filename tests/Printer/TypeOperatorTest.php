<?php

declare(strict_types=1);

use Verse\TsType;

it('prints `keyof` before the type', function () {
    expect(TsType::keyof(TsType::typeof('status')))->toPrint('keyof typeof status');
});

it('parenthesizes a union', function () {
    expect(TsType::keyof(TsType::union(TsType::reference('A'), TsType::reference('B'))))->toPrint('keyof (A | B)');
});
