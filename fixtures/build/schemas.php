<?php

declare(strict_types=1);

use Verse\File;
use Verse\Node\Expression;
use Verse\TsExpression;
use Verse\TsStatement;
use Verse\TsType;

$zod = fn(string $method, Expression ...$arguments): Expression => TsExpression::identifier('z', from: 'zod')->propertyAccess($method)->call(...$arguments);

return new File()
    ->add(
        TsStatement::const('Post', $zod('object', TsExpression::object(
            TsExpression::property('id', $zod('number')),
            TsExpression::property('title', $zod('string')->propertyAccess('nullable')->call()),
            TsExpression::property('status', $zod('enum', TsExpression::array(
                TsExpression::string('draft'),
                TsExpression::string('published'),
            ))),
        )))->export(),
    )
    ->add(
        TsStatement::type(
            'Post',
            TsType::reference(['z', 'infer'], from: 'zod')->withTypeArguments(TsType::typeof('Post')),
        )->export(),
    );
