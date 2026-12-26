<?php

declare(strict_types=1);

use Verse\TsType;

it('prints brackets after the element type', function () {
    expect(TsType::array(TsType::array(TsType::string())))->toPrint('string[][]');
});

it('parenthesizes an element type that would take the brackets for itself', function () {
    expect(TsType::array(TsType::union(TsType::string(), TsType::null())))->toPrint('(string | null)[]')
        ->and(TsType::array(TsType::keyof(TsType::reference('Post'))))->toPrint('(keyof Post)[]')
        ->and(TsType::array(TsType::typeof('post')))->toPrint('(typeof post)[]');
});
