<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use InvalidArgumentException;
use Verse\Node\Concerns\CanChain;
use Verse\Node\Expression;

final class Identifier implements Expression
{
    use CanChain;

    private const string PATTERN = '/^[$_\p{L}\p{Nl}][$\x{200C}\x{200D}\p{L}\p{Nl}\p{Mn}\p{Mc}\p{Nd}\p{Pc}]*$/Du';

    private const array RESERVED_EVERYWHERE = [
        'break', 'case', 'catch', 'class', 'const', 'continue', 'debugger', 'default', 'delete', 'do', 'else',
        'enum', 'export', 'extends', 'false', 'finally', 'for', 'function', 'if', 'import', 'in', 'instanceof',
        'new', 'null', 'return', 'super', 'switch', 'this', 'throw', 'true', 'try', 'typeof', 'var', 'void',
        'while', 'with',
    ];

    private const array RESERVED_IN_MODULES = [
        'arguments', 'await', 'eval', 'implements', 'interface', 'let', 'package', 'private', 'protected',
        'public', 'static', 'yield',
    ];

    public function __construct(public readonly string $name)
    {
        if (!self::isIdentifierName($name) || in_array($name, [...self::RESERVED_EVERYWHERE, ...self::RESERVED_IN_MODULES], true)) {
            throw new InvalidArgumentException("'{$name}' is not a valid TypeScript identifier.");
        }
    }

    public static function isIdentifierName(string $name): bool
    {
        return preg_match(self::PATTERN, $name) === 1;
    }

    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Primary;
    }
}
