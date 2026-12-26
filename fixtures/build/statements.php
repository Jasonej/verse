<?php

declare(strict_types=1);

use Verse\File;
use Verse\TsExpression;
use Verse\TsStatement;

return new File()
    ->add(
        TsStatement::expression(
            TsExpression::identifier('console')->propertyAccess('log')->call(TsExpression::string('draft')),
        ),
    );
