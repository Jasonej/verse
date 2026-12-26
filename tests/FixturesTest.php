<?php

declare(strict_types=1);

it('builds the expected file', function (string $name) {
    $fixtures = dirname(__DIR__).'/fixtures';

    $file = require "{$fixtures}/build/{$name}.php";

    expect($file->print())->toBe(file_get_contents("{$fixtures}/expected/{$name}.ts"));
})->with(['annotations', 'enums', 'expressions', 'imports', 'interfaces', 'literals', 'schemas', 'statements', 'types']);
