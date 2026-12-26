<?php

declare(strict_types=1);

use Verse\File;
use Verse\TsStatement;
use Verse\TsType;

return new File()
    ->add(
        TsStatement::interface('LocalInterface'),
        TsStatement::interface(
            'ExportedInterface',
            TsType::property('id', TsType::number()),
            TsType::property('title', TsType::string())->optional(),
        )->extends(TsType::reference('LocalInterface'))->export(),
    );
