<?php

declare(strict_types=1);

use Verse\File;
use Verse\TsExpression;
use Verse\TsStatement;

return new File()
    ->add(
        TsStatement::const('localAsConst', TsExpression::asConst(TsExpression::array(TsExpression::string('draft')))),
        TsStatement::const('exportedAsConst', TsExpression::asConst(TsExpression::object(
            TsExpression::property('Draft', TsExpression::string('draft')),
        )))->export(),
    )
    ->add(
        TsStatement::const('localCall', TsExpression::identifier('String')->call(TsExpression::number(1))),
        TsStatement::const('exportedCall', TsExpression::identifier('Object')->propertyAccess('keys')->call(
            TsExpression::object(TsExpression::property('draft', TsExpression::string('Draft'))),
        ))->export(),
    )
    ->add(
        TsStatement::const('localPropertyAccess', TsExpression::string('draft')->propertyAccess('length')),
        TsStatement::const('exportedPropertyAccess', TsExpression::array()->propertyAccess('length'))->export(),
    );
