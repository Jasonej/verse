<?php

declare(strict_types=1);

namespace Verse;

use InvalidArgumentException;
use Verse\Node\Expression\ImportedIdentifier;

/** @internal */
final class Imports
{
    /** @var array<string, array{from: string, name: string, local: string, typeOnly: bool}> */
    private array $bindings = [];

    public function add(ImportedIdentifier $import, bool $typeOnly): void
    {
        $local = $import->local->name;
        $existing = $this->bindings[$local] ?? null;

        if ($existing !== null && ($existing['from'] !== $import->from || $existing['name'] !== $import->exported->name)) {
            throw new InvalidArgumentException("Two different imports are both named '{$local}'. Rename one with `as:`.");
        }

        $this->bindings[$local] = [
            'from' => $import->from,
            'name' => $import->exported->name,
            'local' => $local,
            'typeOnly' => $typeOnly && ($existing['typeOnly'] ?? true),
        ];
    }

    /** @return list<non-empty-list<array{from: string, name: string, local: string, typeOnly: bool}>> */
    public function byPath(): array
    {
        $bindings = array_values($this->bindings);

        usort($bindings, fn(array $a, array $b): int => [
            strtolower($a['from']), $a['from'], strtolower($a['name']), $a['name'], $a['local'],
        ] <=> [
            strtolower($b['from']), $b['from'], strtolower($b['name']), $b['name'], $b['local'],
        ]);

        $paths = [];

        foreach ($bindings as $binding) {
            $paths[$binding['from']][] = $binding;
        }

        return array_values($paths);
    }

    public function has(string $local): bool
    {
        return isset($this->bindings[$local]);
    }
}
