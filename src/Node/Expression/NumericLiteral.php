<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use InvalidArgumentException;
use Verse\Node\Concerns\CanChain;
use Verse\Node\Expression;

final readonly class NumericLiteral implements Expression
{
    use CanChain;

    private const int MAX_SAFE_INTEGER = 9007199254740991;

    public function __construct(public int|float $value)
    {
        self::assertExact($value);

        if (self::isNegative($value)) {
            throw new InvalidArgumentException('A numeric literal cannot be negative. Apply a minus operator to it.');
        }
    }

    public static function assertExact(int|float $value): void
    {
        if (is_float($value) && !is_finite($value)) {
            throw new InvalidArgumentException('NaN and Infinity are names in TypeScript, not numeric literals.');
        }

        if (is_int($value) && ($value > self::MAX_SAFE_INTEGER || $value < -self::MAX_SAFE_INTEGER)) {
            throw new InvalidArgumentException("JavaScript cannot hold {$value} exactly. Pass it as a string.");
        }
    }

    public static function isNegative(int|float $value): bool
    {
        return str_starts_with((string) json_encode($value), '-');
    }

    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Primary;
    }
}
