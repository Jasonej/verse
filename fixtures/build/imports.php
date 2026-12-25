<?php

declare(strict_types=1);

use Verse\File;
use Verse\TsExpression;
use Verse\TsStatement;
use Verse\TsType;

return new File()
    ->add(
        TsStatement::type('LocalStatus', TsType::reference('Status', from: './status')),
        TsStatement::type('ExportedStatus', TsType::reference('Status', from: './user', as: 'UserStatus'))->export(),
    )
    ->add(
        TsStatement::const('localDefault', TsExpression::identifier('defaultStatus', from: './status'))
            ->annotate(TsType::reference('Status', from: './status')),
        TsStatement::const('exportedDefault', TsExpression::identifier('defaultStatus', from: './status'))
            ->annotate(TsType::typeof('defaultStatus', from: './status'))
            ->export(),
    );
