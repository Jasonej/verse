<?php

declare(strict_types=1);

use Verse\File;
use Verse\TsExpression;
use Verse\TsParameter;
use Verse\TsStatement;
use Verse\TsType;

return new File()
    ->add(
        TsStatement::expression(
            TsExpression::identifier('console')->propertyAccess('log')->call(TsExpression::string('draft')),
        ),
    )
    ->add(
        TsStatement::function('localFunction', [], TsStatement::block()),
        TsStatement::function('exportedFunction', [TsParameter::named('value', TsType::number())], TsStatement::block(
            TsStatement::return(TsExpression::identifier('value')),
        ))->annotate(TsType::number())->export(),
    )
    ->add(
        TsStatement::if(TsExpression::identifier('console'), TsStatement::block(
            TsStatement::expression(
                TsExpression::identifier('console')->propertyAccess('log')->call(TsExpression::string('published')),
            ),
        )),
    );
