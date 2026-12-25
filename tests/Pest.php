<?php

declare(strict_types=1);

use Verse\Node\Expression;
use Verse\Node\Statement;
use Verse\Node\Type;
use Verse\Printer;

expect()->extend('toPrint', function (string $source) {
    $printer = new Printer;

    $printed = match (true) {
        $this->value instanceof Expression => $printer->expression($this->value),
        $this->value instanceof Statement => $printer->statement($this->value),
        $this->value instanceof Type => $printer->type($this->value),
    };

    expect($printed)->toBe($source);

    return $this;
});
