<?php

declare(strict_types=1);

use Verse\TsExpression;

it('rejects two properties with the same name', function () {
    TsExpression::object(
        TsExpression::property('status', TsExpression::string('a')),
        TsExpression::property('status', TsExpression::string('b')),
    );
})->throws(InvalidArgumentException::class);
