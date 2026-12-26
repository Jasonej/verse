<?php

declare(strict_types=1);

use Verse\File;
use Verse\TsExpression;
use Verse\TsParameter;
use Verse\TsStatement;
use Verse\TsType;

return new File()
    ->add(
        TsStatement::type('LocalArray', TsType::array(TsType::string())),
        TsStatement::type('ExportedArray', TsType::array(TsType::union(
            TsType::literal('draft'),
            TsType::literal('published'),
        )))->export(),
    )
    ->add(
        TsStatement::type('LocalFunction', TsType::function([], TsType::void())),
        TsStatement::type('ExportedFunction', TsType::function(
            [TsParameter::named('id', TsType::number())],
            TsType::string(),
        ))->export(),
    )
    ->add(
        TsStatement::type('LocalIndexedAccess', TsType::indexedAccess(
            TsType::reference('LocalKeyword'),
            TsType::literal('length'),
        )),
        TsStatement::type('ExportedIndexedAccess', TsType::indexedAccess(
            TsType::typeof('exportedValue'),
            TsType::literal('length'),
        ))->export(),
    )
    ->add(
        TsStatement::type('LocalKeyof', TsType::keyof(TsType::reference('LocalKeyword'))),
        TsStatement::type('ExportedKeyof', TsType::keyof(TsType::union(
            TsType::reference('LocalKeyword'),
            TsType::reference('ExportedKeyword'),
        )))->export(),
    )
    ->add(
        TsStatement::type('LocalKeyword', TsType::string()),
        TsStatement::type('ExportedKeyword', TsType::number())->export(),
    )
    ->add(
        TsStatement::type('LocalLiteral', TsType::literal('draft')),
        TsStatement::type('ExportedLiteral', TsType::literal(-1))->export(),
    )
    ->add(
        TsStatement::type('LocalObject', TsType::typeLiteral()),
        TsStatement::type('ExportedObject', TsType::typeLiteral(
            TsType::property('id', TsType::number()),
            TsType::property('title', TsType::union(TsType::string(), TsType::null()))->optional(),
        ))->export(),
    )
    ->add(
        TsStatement::type('LocalQualifiedReference', TsType::reference(['Intl', 'Collator'])),
        TsStatement::type('ExportedQualifiedReference', TsType::reference(['Intl', 'NumberFormat']))->export(),
    )
    ->add(
        TsStatement::type('LocalReference', TsType::reference('LocalKeyword')),
        TsStatement::type('ExportedReference', TsType::reference('ExportedKeyword'))->export(),
    )
    ->add(
        TsStatement::const('localValue', TsExpression::string('draft')),
        TsStatement::type('LocalTypeof', TsType::typeof('localValue')),
        TsStatement::const('exportedValue', TsExpression::string('published'))->export(),
        TsStatement::type('ExportedTypeof', TsType::typeof('exportedValue'))->export(),
    )
    ->add(
        TsStatement::type('LocalUnion', TsType::union(TsType::string(), TsType::null())),
        TsStatement::type('ExportedUnion', TsType::union(
            TsType::literal('draft'),
            TsType::literal('published'),
        ))->export(),
    );
