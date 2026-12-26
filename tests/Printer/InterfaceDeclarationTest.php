<?php

declare(strict_types=1);

use Verse\File;
use Verse\TsStatement;
use Verse\TsType;

it('lists what it extends, on a copy', function () {
    $interface = TsStatement::interface('Post');

    expect($interface->extends(TsType::reference('Model'), TsType::reference('Dated')))
        ->toPrint('interface Post extends Model, Dated {}')
        ->and($interface)->toPrint('interface Post {}');
});

it('imports what it extends as a type', function () {
    $interface = TsStatement::interface('Post')->extends(TsType::reference('Model', from: './model'));

    expect(new File()->add($interface)->print())
        ->toBe("import type { Model } from './model';\n\ninterface Post extends Model {}\n");
});
