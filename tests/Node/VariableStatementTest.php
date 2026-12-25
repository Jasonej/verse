<?php

declare(strict_types=1);

use Verse\Node\Statement\VariableKind;
use Verse\Node\Statement\VariableStatement;
use Verse\TsExpression;

it('rejects a const without a value', function () {
    new VariableStatement(VariableKind::Const, TsExpression::identifier('status'));
})->throws(InvalidArgumentException::class);
