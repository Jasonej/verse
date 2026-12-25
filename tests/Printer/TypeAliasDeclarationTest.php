<?php

declare(strict_types=1);

use Verse\TsStatement;
use Verse\TsType;

it('prints a type alias', function () {
    expect(TsStatement::type('Name', TsType::string()))->toPrint('type Name = string;');
});

it('prints an exported type alias', function () {
    expect(TsStatement::type('Name', TsType::string())->export())->toPrint('export type Name = string;');
});
