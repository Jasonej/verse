<?php

declare(strict_types=1);

use Verse\TsType;

it('prints the index in brackets', function () {
    expect(TsType::indexedAccess(TsType::reference('Post'), TsType::literal('id')))->toPrint("Post['id']");
});

it('parenthesizes `typeof` for the reader', function () {
    expect(TsType::indexedAccess(TsType::typeof('Status'), TsType::keyof(TsType::typeof('Status'))))
        ->toPrint('(typeof Status)[keyof typeof Status]');
});
