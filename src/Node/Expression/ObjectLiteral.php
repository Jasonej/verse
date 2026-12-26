<?php

declare(strict_types=1);

namespace Verse\Node\Expression;

use InvalidArgumentException;
use Verse\Node\Concerns\CanChain;
use Verse\Node\Expression;
use Verse\Node\ObjectElement;
use Verse\Node\ObjectElement\PropertyAssignment;

final readonly class ObjectLiteral implements Expression
{
    use CanChain;

    /** @var list<ObjectElement> */
    public array $elements;

    public function __construct(ObjectElement ...$elements)
    {
        $this->elements = array_values($elements);

        $this->assertUniqueNames();
    }

    public function precedence(): OperatorPrecedence
    {
        return OperatorPrecedence::Primary;
    }

    private function assertUniqueNames(): void
    {
        $names = [];

        foreach ($this->elements as $element) {
            if (!$element instanceof PropertyAssignment) {
                continue;
            }

            if (in_array($element->name, $names, true)) {
                throw new InvalidArgumentException("An object cannot have two '{$element->name}' properties.");
            }

            $names[] = $element->name;
        }
    }
}
