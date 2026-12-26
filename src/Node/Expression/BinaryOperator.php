<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

enum BinaryOperator: string
{
    case AmpersandAmpersand = '&&';
    case Asterisk = '*';
    case AsteriskAsterisk = '**';
    case BarBar = '||';
    case EqualsEquals = '==';
    case EqualsEqualsEquals = '===';
    case ExclamationEquals = '!=';
    case ExclamationEqualsEquals = '!==';
    case GreaterThan = '>';
    case GreaterThanEquals = '>=';
    case LessThan = '<';
    case LessThanEquals = '<=';
    case Minus = '-';
    case Percent = '%';
    case Plus = '+';
    case QuestionQuestion = '??';
    case Slash = '/';

    public function precedence(): OperatorPrecedence
    {
        return match ($this) {
            self::AmpersandAmpersand => OperatorPrecedence::LogicalAnd,
            self::Asterisk, self::Percent, self::Slash => OperatorPrecedence::Multiplicative,
            self::AsteriskAsterisk => OperatorPrecedence::Exponentiation,
            self::BarBar => OperatorPrecedence::LogicalOr,
            self::EqualsEquals, self::EqualsEqualsEquals, self::ExclamationEquals,
            self::ExclamationEqualsEquals => OperatorPrecedence::Equality,
            self::GreaterThan, self::GreaterThanEquals, self::LessThan,
            self::LessThanEquals => OperatorPrecedence::Relational,
            self::Minus, self::Plus => OperatorPrecedence::Additive,
            self::QuestionQuestion => OperatorPrecedence::Coalesce,
        };
    }
}
