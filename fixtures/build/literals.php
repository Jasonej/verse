<?php

declare(strict_types=1);

use Verse\File;
use Verse\TsExpression;
use Verse\TsStatement;

return new File()
    ->add(
        TsStatement::const('localObject', TsExpression::object()),
        TsStatement::const('exportedObject', TsExpression::object(
            TsExpression::property('content-type', TsExpression::string('application/json')),
        ))->export(),
    )
    ->add(
        TsStatement::const('localString', TsExpression::string('draft')),
        TsStatement::const('exportedString', TsExpression::string('published'))->export(),
    );
