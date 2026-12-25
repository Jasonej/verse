<?php

declare(strict_types=1);

use Verse\File;
use Verse\TsStatement;
use Verse\TsType;

return new File()
    ->add(
        TsStatement::type('LocalKeyword', TsType::string()),
        TsStatement::type('ExportedKeyword', TsType::number())->export(),
    );
