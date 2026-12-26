<?php

declare(strict_types=1);

use Verse\File;
use Verse\Node\Statement;
use Verse\TsExpression;
use Verse\TsStatement;

function aConst(string $name): Statement
{
    return TsStatement::const($name, TsExpression::string('a'));
}

it('prints the statements of one group on consecutive lines, in order', function () {
    $output = new File()->add(aConst('first'), aConst('second'))->print();

    expect($output)->toBe("const first = 'a';\nconst second = 'a';\n");
});

it('separates groups with a blank line', function () {
    $output = new File()->add(aConst('first'))->add(aConst('second'))->print();

    expect($output)->toBe("const first = 'a';\n\nconst second = 'a';\n");
});

it('adds nothing for an empty group', function () {
    $output = new File()->add(aConst('first'))->add()->add(aConst('second'))->print();

    expect($output)->toBe("const first = 'a';\n\nconst second = 'a';\n");
});

it('rejects a `return` outside a function', function () {
    new File()->add(TsStatement::return());
})->throws(InvalidArgumentException::class);

it('rejects a `return` inside a top-level `if`', function () {
    $return = TsStatement::block(TsStatement::return());

    new File()->add(TsStatement::if(TsExpression::boolean(true), TsStatement::block(), $return));
})->throws(InvalidArgumentException::class);
