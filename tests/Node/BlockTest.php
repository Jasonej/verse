<?php

declare(strict_types=1);

use Verse\TsExpression;
use Verse\TsStatement;

it('rejects an exported statement', function () {
    TsStatement::block(TsStatement::const('id', TsExpression::number(1))->export());
})->throws(InvalidArgumentException::class);
