<?php

declare(strict_types=1);

use Verse\File;
use Verse\Node\Expression\BinaryOperator;
use Verse\Node\Expression\PrefixOperator;
use Verse\TsExpression;
use Verse\TsParameter;
use Verse\TsStatement;
use Verse\TsType;

return new File()
    ->add(
        TsStatement::const('localArrow', TsExpression::arrowFunction([], TsExpression::object())),
        TsStatement::const('exportedArrow', TsExpression::arrowFunction(
            [TsParameter::named('value', TsType::number())],
            TsExpression::binary(TsExpression::identifier('value'), BinaryOperator::Plus, TsExpression::number(1)),
        ))->export(),
    )
    ->add(
        TsStatement::const('localAsConst', TsExpression::asConst(TsExpression::array(TsExpression::string('draft')))),
        TsStatement::const('exportedAsConst', TsExpression::asConst(TsExpression::object(
            TsExpression::property('Draft', TsExpression::string('draft')),
        )))->export(),
    )
    ->add(
        TsStatement::const('localBinary', TsExpression::binary(
            TsExpression::number(1),
            BinaryOperator::Plus,
            TsExpression::number(1),
        )),
        TsStatement::const('exportedBinary', TsExpression::binary(
            TsExpression::binary(TsExpression::identifier('localBinary'), BinaryOperator::GreaterThan, TsExpression::number(1)),
            BinaryOperator::AmpersandAmpersand,
            TsExpression::binary(TsExpression::identifier('localBinary'), BinaryOperator::LessThan, TsExpression::number(3)),
        ))->export(),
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
    )
    ->add(
        TsStatement::const('localUnary', TsExpression::prefixUnary(PrefixOperator::Exclamation, TsExpression::boolean(true))),
        TsStatement::const('exportedUnary', TsExpression::typeof(TsExpression::string('draft')))->export(),
    );
