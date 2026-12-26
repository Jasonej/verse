<?php

declare(strict_types=1);

namespace Verse;

use Verse\Node\Expression\ImportedIdentifier;
use Verse\Node\Type;
use Verse\Node\Type\IndexedAccessType;
use Verse\Node\Type\KeywordType;
use Verse\Node\Type\LiteralType;
use Verse\Node\Type\TypeKeyword;
use Verse\Node\Type\TypeOperator;
use Verse\Node\Type\TypeOperatorKind;
use Verse\Node\Type\TypeQuery;
use Verse\Node\Type\TypeReference;
use Verse\Node\Type\UnionType;

final class TsType
{
    public static function any(): KeywordType
    {
        return new KeywordType(TypeKeyword::Any);
    }

    public static function bigint(): KeywordType
    {
        return new KeywordType(TypeKeyword::Bigint);
    }

    public static function boolean(): KeywordType
    {
        return new KeywordType(TypeKeyword::Boolean);
    }

    public static function indexedAccess(Type $objectType, Type $indexType): IndexedAccessType
    {
        return new IndexedAccessType($objectType, $indexType);
    }

    public static function keyof(Type $type): TypeOperator
    {
        return new TypeOperator(TypeOperatorKind::Keyof, $type);
    }

    public static function literal(string|int|float|bool $value): LiteralType
    {
        return new LiteralType(match (true) {
            is_bool($value) => TsExpression::boolean($value),
            is_string($value) => TsExpression::string($value),
            default => TsExpression::number($value),
        });
    }

    public static function never(): KeywordType
    {
        return new KeywordType(TypeKeyword::Never);
    }

    public static function null(): LiteralType
    {
        return new LiteralType(TsExpression::null());
    }

    public static function number(): KeywordType
    {
        return new KeywordType(TypeKeyword::Number);
    }

    public static function reference(string $name, ?string $from = null, ?string $as = null): TypeReference
    {
        return new TypeReference(ImportedIdentifier::for($name, $from, $as));
    }

    public static function string(): KeywordType
    {
        return new KeywordType(TypeKeyword::String);
    }

    public static function symbol(): KeywordType
    {
        return new KeywordType(TypeKeyword::Symbol);
    }

    public static function typeof(string $name, ?string $from = null, ?string $as = null): TypeQuery
    {
        return new TypeQuery(ImportedIdentifier::for($name, $from, $as));
    }

    public static function undefined(): KeywordType
    {
        return new KeywordType(TypeKeyword::Undefined);
    }

    public static function union(Type ...$types): UnionType
    {
        return new UnionType(...$types);
    }

    public static function unknown(): KeywordType
    {
        return new KeywordType(TypeKeyword::Unknown);
    }

    public static function void(): KeywordType
    {
        return new KeywordType(TypeKeyword::Void);
    }
}
