<?php

declare(strict_types=1);

use Verse\File;
use Verse\Node\Type;
use Verse\TsExpression;
use Verse\TsStatement;
use Verse\TsType;

function printAlias(Type ...$types): string
{
    return new File()->add(TsStatement::type('Alias', TsType::union(...$types)))->print();
}

it('imports a name used only as a type with `import type`', function () {
    expect(printAlias(TsType::reference('Status', from: './status')))
        ->toBe("import type { Status } from './status';\n\ntype Alias = Status;\n");
});

it('imports a value without `type`', function () {
    $output = new File()->add(TsStatement::const('status', TsExpression::identifier('draft', from: './status')))->print();

    expect($output)->toBe("import { draft } from './status';\n\nconst status = draft;\n");
});

it('marks the names used only as types when a path also provides values', function () {
    $output = new File()->add(
        TsStatement::const('status', TsExpression::identifier('draft', from: './status'))
            ->annotate(TsType::reference('Status', from: './status')),
    )->print();

    expect($output)->toStartWith("import { draft, type Status } from './status';\n");
});

it('keeps a name as a value however else it is used', function () {
    $output = new File()->add(
        TsStatement::const('status', TsExpression::identifier('draft', from: './status'))
            ->annotate(TsType::typeof('draft', from: './status')),
    )->print();

    expect($output)->toStartWith("import { draft } from './status';\n");
});

it('writes one sorted import for each path, with paths sorted', function () {
    expect(printAlias(
        TsType::reference('Zed', from: './b'),
        TsType::reference('beta', from: './a'),
        TsType::reference('Alpha', from: './a'),
        TsType::reference('Zed', from: './b'),
    ))->toStartWith("import type { Alpha, beta } from './a';\nimport type { Zed } from './b';\n\n");
});

it('renames an import with `as`', function () {
    expect(printAlias(
        TsType::reference('Status', from: './status'),
        TsType::reference('Status', from: './user', as: 'UserStatus'),
    ))->toBe(
        "import type { Status } from './status';\nimport type { Status as UserStatus } from './user';\n\n"
        ."type Alias = Status | UserStatus;\n",
    );
});

it('collects from nested nodes', function () {
    $output = new File()->add(TsStatement::const('statuses', TsExpression::array(
        TsExpression::object(TsExpression::property('value', TsExpression::identifier('draft', from: './status'))),
    )))->print();

    expect($output)->toStartWith("import { draft } from './status';\n");
});

it('imports nothing for a name without a path', function () {
    expect(printAlias(TsType::reference('Status')))->toBe("type Alias = Status;\n");
});

it('prints the same output each time', function () {
    $file = new File()->add(TsStatement::type('Alias', TsType::reference('Status', from: './status')));

    expect($file->print())->toBe($file->print());
});

it('rejects one name imported from two places', function () {
    printAlias(TsType::reference('Status', from: './status'), TsType::reference('Status', from: './user'));
})->throws(InvalidArgumentException::class);

it('rejects an import with the name of a declaration in the file', function () {
    printAlias(TsType::reference('Alias', from: './alias'));
})->throws(InvalidArgumentException::class);

it('imports the first part of a dotted name', function () {
    expect(printAlias(TsType::reference(['z', 'infer'], from: 'zod')))->toBe("import type { z } from 'zod';\n\ntype Alias = z.infer;\n");
});
