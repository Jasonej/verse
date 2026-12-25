<?php

declare(strict_types=1);

use Verse\TsType;

it('joins its types', function () {
    expect(TsType::union(TsType::string(), TsType::number(), TsType::null()))->toPrint('string | number | null');
});

it('prints a single member on its own', function () {
    expect(TsType::union(TsType::literal('draft')))->toPrint("'draft'");
});
