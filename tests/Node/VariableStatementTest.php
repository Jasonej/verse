<?php

declare(strict_types=1);

use Verse\Node\Statement\VariableKind;
use Verse\Node\Statement\VariableStatement;

it('rejects a const without a value', function () {
    new VariableStatement(VariableKind::Const, 'status');
})->throws(InvalidArgumentException::class);
