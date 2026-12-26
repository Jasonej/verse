<?php

declare(strict_types=1);

use Verse\File;
use Verse\TsExpression;
use Verse\TsStatement;

return new File()
    ->add(
        TsStatement::const('localPropertyAccess', TsExpression::string('draft')->propertyAccess('length')),
        TsStatement::const('exportedPropertyAccess', TsExpression::array()->propertyAccess('length'))->export(),
    );
