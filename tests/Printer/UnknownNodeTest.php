<?php

declare(strict_types=1);

use Verse\Node\Expression;
use Verse\Node\Statement;

it('refuses to print a node Verse did not define', function (Expression|Statement $node) {
    expect($node)->toPrint('');
})->with([
    'expression' => fn() => new class implements Expression {},
    'statement' => fn() => new class implements Statement {},
])->throws(InvalidArgumentException::class, 'Cannot print');
