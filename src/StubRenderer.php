<?php

namespace Mpietrucha\Support;

use Illuminate\Support\Collection;

/**
 * @phpstan-type StubReplacements array<string, string>
 */
class StubRenderer
{
    protected static string $defaultPrefix = '{{ ';

    protected static string $defaultSuffix = ' }}';

    public static function setDefaultPrefix(string $defaultPrefix): void
    {
        static::$defaultPrefix = $defaultPrefix;
    }

    public static function setDefaultSuffix(string $defaultSuffix): void
    {
        static::$defaultSuffix = $defaultSuffix;
    }

    public static function getDefaultPrefix(): string
    {
        return static::$defaultPrefix;
    }

    public static function getDefaultSuffix(): string
    {
        return static::$defaultSuffix;
    }

    /**
     * @param  StubReplacements  $replacements
     */
    public static function render(string $stub, array $replacements, ?string $prefix = null, ?string $suffix = null): string
    {
        $replacements = Collection::make($replacements)->flip();

        if ($replacements->isEmpty()) {
            return $stub;
        }

        $replacements = $replacements->map(static fn (string $name, string $value): string => Str::wrap(
            $name,
            $prefix ?? static::getDefaultPrefix(),
            $suffix ?? static::getDefaultSuffix(),
        ))->flip()->all();

        return Str::swap($replacements, $stub);
    }

    /**
     * @param  StubReplacements  $replacements
     */
    public static function renderFile(string $path, array $replacements, ?string $prefix = null, ?string $suffix = null): string
    {
        $stub = Filesystem::get($path);

        return static::render($stub, $replacements, $prefix, $suffix);
    }
}
