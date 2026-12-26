<?php

declare(strict_types=1);

use Verse\TsType;

it('prints an empty object type on one line', function () {
    expect(TsType::typeLiteral())->toPrint('{}');
});

it('prints one property per line, indenting nested object types', function () {
    $type = TsType::typeLiteral(TsType::property('author', TsType::union(
        TsType::typeLiteral(TsType::property('id', TsType::number())),
        TsType::null(),
    )));

    expect($type)->toPrint("{\n    author: {\n        id: number;\n    } | null;\n}");
});

it('marks an optional property, on a copy', function () {
    $property = TsType::property('title', TsType::string());

    expect(TsType::typeLiteral($property->optional()))->toPrint("{\n    title?: string;\n}")
        ->and(TsType::typeLiteral($property))->toPrint("{\n    title: string;\n}");
});

it('quotes every key when one needs it', function () {
    $type = TsType::typeLiteral(
        TsType::property('content-type', TsType::string()),
        TsType::property('id', TsType::number()),
    );

    expect($type)->toPrint("{\n    'content-type': string;\n    'id': number;\n}");
});
