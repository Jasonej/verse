<?php

declare(strict_types=1);

use Verse\TsExpression;
use Verse\TsStatement;
use Verse\TsType;

it('prints a declaration with a value', function (string $kind) {
    expect(TsStatement::$kind('status', TsExpression::string('draft')))->toPrint("{$kind} status = 'draft';");
})->with(['const', 'let', 'var']);

it('prints a declaration without a value', function (string $kind) {
    expect(TsStatement::$kind('status'))->toPrint("{$kind} status;");
})->with(['let', 'var']);

it('prints an exported declaration', function () {
    expect(TsStatement::const('status', TsExpression::string('draft'))->export())->toPrint("export const status = 'draft';");
});

it('prints a type annotation before the value', function () {
    expect(TsStatement::const('status', TsExpression::string('draft'))->annotate(TsType::string()))
        ->toPrint("const status: string = 'draft';");
});

it('prints a type annotation without a value', function () {
    expect(TsStatement::let('status')->annotate(TsType::string()))->toPrint('let status: string;');
});

it('keeps the annotation and the modifier in either order', function () {
    $declaration = TsStatement::let('status');

    expect($declaration->annotate(TsType::string())->export())->toPrint('export let status: string;')
        ->and($declaration->export()->annotate(TsType::string()))->toPrint('export let status: string;')
        ->and($declaration)->toPrint('let status;');
});
