<?php

declare(strict_types=1);

namespace Verse;

use Verse\Node\Expression\ImportedIdentifier;
use Verse\Node\Parameter;
use Verse\Node\Type;
use Verse\Node\Type\ArrayType;
use Verse\Node\Type\FunctionType;
use Verse\Node\Type\IndexedAccessType;
use Verse\Node\Type\KeywordType;
use Verse\Node\Type\LiteralType;
use Verse\Node\Type\QualifiedName;
use Verse\Node\Type\TypeKeyword;
use Verse\Node\Type\TypeLiteral;
use Verse\Node\Type\TypeOperator;
use Verse\Node\Type\TypeOperatorKind;
use Verse\Node\Type\TypeQuery;
use Verse\Node\Type\TypeReference;
use Verse\Node\Type\UnionType;
use Verse\Node\TypeElement;
use Verse\Node\TypeElement\PropertySignature;

final class TsType
{
    public static function any(): KeywordType
    {
        return new KeywordType(TypeKeyword::Any);
    }

    public static function array(Type $elementType): ArrayType
    {
        return new ArrayType($elementType);
    }

    public static function bigint(): KeywordType
    {
        return new KeywordType(TypeKeyword::Bigint);
    }

    public static function boolean(): KeywordType
    {
        return new KeywordType(TypeKeyword::Boolean);
    }

    /** @param list<Parameter> $parameters */
    public static function function(array $parameters, Type $returnType): FunctionType
    {
        return new FunctionType($parameters, $returnType);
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

    public static function property(string $name, Type $type): PropertySignature
    {
        return new PropertySignature($name, $type);
    }

    /**
     * @param string|non-empty-list<string> $name the parts of a dotted name, such as `['z', 'infer']`; `from:` and
     *                                            `as:` apply to the first
     */
    public static function reference(string|array $name, ?string $from = null, ?string $as = null): TypeReference
    {
        $parts = (array) $name;
        $entity = ImportedIdentifier::for($parts[0], $from, $as);

        foreach (array_slice($parts, 1) as $part) {
            $entity = new QualifiedName($entity, $part);
        }

        return new TypeReference($entity);
    }

    public static function string(): KeywordType
    {
        return new KeywordType(TypeKeyword::String);
    }

    public static function symbol(): KeywordType
    {
        return new KeywordType(TypeKeyword::Symbol);
    }

    public static function typeLiteral(TypeElement ...$members): TypeLiteral
    {
        return new TypeLiteral(...$members);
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
