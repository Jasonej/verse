<?php

declare(strict_types=1);

use Verse\File;
use Verse\TsExpression;
use Verse\TsStatement;
use Verse\TsType;

return new File()
    ->add(
        TsStatement::const('localConst', TsExpression::string('draft'))->annotate(TsType::string()),
        TsStatement::const('exportedConst', TsExpression::string('published'))
            ->annotate(TsType::union(TsType::literal('draft'), TsType::literal('published')))
            ->export(),
    )
    ->add(
        TsStatement::let('localLet')->annotate(TsType::number()),
        TsStatement::let('exportedLet', TsExpression::null())
            ->annotate(TsType::union(TsType::string(), TsType::null()))
            ->export(),
    );
