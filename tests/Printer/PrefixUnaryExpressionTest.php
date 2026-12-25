<?php

declare(strict_types=1);

use Verse\Node\Expression\PrefixOperator;
use Verse\Node\Expression\PrefixUnaryExpression;
use Verse\TsExpression;

it('parenthesizes a minus applied to a minus', function () {
    expect(new PrefixUnaryExpression(PrefixOperator::Minus, TsExpression::number(-1)))->toPrint('-(-1)');
});
