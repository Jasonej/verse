<?php

declare(strict_types=1);

use Verse\Node\Concerns\CanChain;
use Verse\Node\Expression;
use Verse\Node\Expression\OperatorPrecedence;
use Verse\Node\ObjectElement;
use Verse\Node\Statement;
use Verse\Node\Type;
use Verse\Node\Type\TypePrecedence;
use Verse\Node\TypeElement;
use Verse\TsExpression;
use Verse\TsType;

it('refuses to print a node Verse did not define', function (Expression|Statement|Type $node) {
    expect($node)->toPrint('');
})->with([
    'expression' => fn() => new class implements Expression
    {
        use CanChain;

        public function precedence(): OperatorPrecedence
        {
            return OperatorPrecedence::Primary;
        }
    },
    'object element' => fn() => TsExpression::object(new class implements ObjectElement {}),
    'statement' => fn() => new class implements Statement {},
    'type' => fn() => new class implements Type
    {
        public function precedence(): TypePrecedence
        {
            return TypePrecedence::Primary;
        }
    },
    'type element' => fn() => TsType::typeLiteral(new class implements TypeElement {}),
])->throws(InvalidArgumentException::class, 'Cannot print');
