<?php

declare(strict_types=1);

namespace Verse\Node;

use Verse\Node\Expression\OperatorPrecedence;
use Verse\Node\Expression\PropertyAccessExpression;

interface Expression extends Node
{
    public function precedence(): OperatorPrecedence;

    public function propertyAccess(string $name): PropertyAccessExpression;
}
