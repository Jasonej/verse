<?php

declare(strict_types=1);

use Verse\Node\Modifier;
use Verse\TsExpression;
use Verse\TsStatement;

it('adds a modifier once, to a copy', function () {
    $status = TsStatement::const('status', TsExpression::string('draft'));

    expect($status->export()->export()->modifiers)->toBe([Modifier::Export])
        ->and($status->modifiers)->toBe([]);
});

it('lists modifiers in the order TypeScript requires them to be written', function () {
    expect(array_column(Modifier::cases(), 'value'))->toBe([
        'export', 'default', 'declare', 'public', 'private', 'protected', 'abstract', 'static',
        'override', 'readonly', 'accessor', 'async', 'const', 'in', 'out',
    ]);
});
