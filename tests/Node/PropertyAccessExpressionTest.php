<?php

declare(strict_types=1);

use Verse\TsExpression;

it('rejects a property that cannot be written after a dot', function () {
    TsExpression::identifier('headers')->propertyAccess('content-type');
})->throws(InvalidArgumentException::class);
