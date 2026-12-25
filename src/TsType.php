<?php

declare(strict_types=1);

namespace Verse;

use Verse\Node\Type\KeywordType;
use Verse\Node\Type\TypeKeyword;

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

    public static function never(): KeywordType
    {
        return new KeywordType(TypeKeyword::Never);
    }

    public static function number(): KeywordType
    {
        return new KeywordType(TypeKeyword::Number);
    }

    public static function string(): KeywordType
    {
        return new KeywordType(TypeKeyword::String);
    }

    public static function symbol(): KeywordType
    {
        return new KeywordType(TypeKeyword::Symbol);
    }

    public static function undefined(): KeywordType
    {
        return new KeywordType(TypeKeyword::Undefined);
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
