<?php

namespace Mpietrucha\Support;

use Illuminate\Support\Collection;

/**
 * @phpstan-type StubReplacements array<string, string>
 */
class StubRenderer
{
    public static function getDefaultPrefix(): string
    {
        return '{{';
    }

    public static function getDefaultSuffix(): string
    {
        return '}}';
    }

    /**
     * @param  StubReplacements  $replacements
     */
    public static function render(string $stub, array $replacements, ?string $prefix = null, ?string $suffix = null): string
    {
        $replacements = Collection::make($replacements);

        if ($replacements->isEmpty()) {
            return $stub;
        }

        $prefix ??= static::getDefaultPrefix();
        $suffix ??= static::getDefaultSuffix();

        return $replacements->reduce(static function (string $stub, string $value, string $name) use ($prefix, $suffix): string {
            $replacements = [
                $prefix . $name . $suffix,
                sprintf('%s %s %s', $prefix, $name, $suffix),
            ];

            return Str::replace($replacements, $value, $stub);
        }, $stub);
    }

    /**
     * @param  StubReplacements  $replacements
     */
    public static function file(string $path, array $replacements, ?string $prefix = null, ?string $suffix = null): string
    {
        $stub = Filesystem::get($path);

        return static::render($stub, $replacements, $prefix, $suffix);
    }
}
