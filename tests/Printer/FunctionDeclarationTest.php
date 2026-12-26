<?php

declare(strict_types=1);

use Verse\TsExpression;
use Verse\TsStatement;
use Verse\TsType;

it('indents its body, and what spans lines inside it', function () {
    $function = TsStatement::function('draft', [], TsStatement::block(
        TsStatement::const('post', TsExpression::object(TsExpression::property('id', TsExpression::number(1)))),
        TsStatement::return(TsExpression::identifier('post')),
    ));

    expect($function)->toPrint("function draft() {\n    const post = {\n        id: 1,\n    };\n    return post;\n}");
});

it('annotates the return type, on a copy', function () {
    $function = TsStatement::function('noop', [], TsStatement::block());

    expect($function->annotate(TsType::void()))->toPrint('function noop(): void {}')
        ->and($function)->toPrint('function noop() {}');
});
