<?php

declare(strict_types=1);

use Verse\TsExpression;
use Verse\TsStatement;

it('prints a declaration with a value', function (string $kind) {
    expect(TsStatement::$kind('status', TsExpression::string('draft')))->toPrint("{$kind} status = 'draft';");
})->with(['const', 'let', 'var']);

it('prints a declaration without a value', function (string $kind) {
    expect(TsStatement::$kind('status'))->toPrint("{$kind} status;");
})->with(['let', 'var']);

it('prints an exported declaration', function () {
    expect(TsStatement::const('status', TsExpression::string('draft'))->export())->toPrint("export const status = 'draft';");
});
