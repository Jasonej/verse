<?php

declare(strict_types=1);

use Verse\File;
use Verse\TsExpression;
use Verse\TsStatement;
use Verse\TsType;

return new File()
    ->add(
        TsStatement::const('Status', TsExpression::asConst(TsExpression::object(
            TsExpression::property('Draft', TsExpression::string('draft')),
            TsExpression::property('Published', TsExpression::string('published')),
        )))->export(),
    )
    ->add(
        TsStatement::type('Status', TsType::indexedAccess(
            TsType::typeof('Status'),
            TsType::keyof(TsType::typeof('Status')),
        ))->export(),
    );
