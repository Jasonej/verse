<?php

declare(strict_types=1);

use Verse\Node\Expression;
use Verse\Node\ObjectElement;
use Verse\Node\Statement;
use Verse\TsExpression;

it('refuses to print a node Verse did not define', function (Expression|Statement $node) {
    expect($node)->toPrint('');
})->with([
    'expression' => fn() => new class implements Expression {},
    'object element' => fn() => TsExpression::object(new class implements ObjectElement {}),
    'statement' => fn() => new class implements Statement {},
])->throws(InvalidArgumentException::class, 'Cannot print');
