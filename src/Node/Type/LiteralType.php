<?php

declare(strict_types=1);

namespace Verse\Node\Type;

use InvalidArgumentException;
use Verse\Node\Expression\BooleanLiteral;
use Verse\Node\Expression\NullLiteral;
use Verse\Node\Expression\NumericLiteral;
use Verse\Node\Expression\PrefixOperator;
use Verse\Node\Expression\PrefixUnaryExpression;
use Verse\Node\Expression\StringLiteral;
use Verse\Node\Type;

final readonly class LiteralType implements Type
{
    public function __construct(
        public BooleanLiteral|NullLiteral|NumericLiteral|PrefixUnaryExpression|StringLiteral $literal,
    ) {
        if (
            $literal instanceof PrefixUnaryExpression
            && ($literal->operator !== PrefixOperator::Minus || !$literal->operand instanceof NumericLiteral)
        ) {
            throw new InvalidArgumentException('The only operator a literal type allows is a minus on a number.');
        }
    }

    public function precedence(): TypePrecedence
    {
        return TypePrecedence::Primary;
    }
}
