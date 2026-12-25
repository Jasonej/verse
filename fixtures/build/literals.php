<?php

declare(strict_types=1);

use Verse\File;
use Verse\TsExpression;
use Verse\TsStatement;

return new File()
    ->add(
        TsStatement::const('localArray', TsExpression::array()),
        TsStatement::const('exportedArray', TsExpression::array(
            TsExpression::string('draft'),
            TsExpression::string('published'),
        ))->export(),
    )
    ->add(
        TsStatement::const('localBoolean', TsExpression::boolean(true)),
        TsStatement::const('exportedBoolean', TsExpression::boolean(false))->export(),
    )
    ->add(
        TsStatement::const('localNull', TsExpression::null()),
        TsStatement::const('exportedNull', TsExpression::null())->export(),
    )
    ->add(
        TsStatement::const('localNumber', TsExpression::number(1.5)),
        TsStatement::const('exportedNumber', TsExpression::number(-1))->export(),
    )
    ->add(
        TsStatement::const('localObject', TsExpression::object()),
        TsStatement::const('exportedObject', TsExpression::object(
            TsExpression::property('content-type', TsExpression::string('application/json')),
        ))->export(),
    )
    ->add(
        TsStatement::const('localString', TsExpression::string('draft')),
        TsStatement::const('exportedString', TsExpression::string('published'))->export(),
    )
    ->add(
        TsStatement::const('localUndefined', TsExpression::undefined()),
        TsStatement::const('exportedUndefined', TsExpression::undefined())->export(),
    );
