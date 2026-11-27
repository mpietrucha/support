<?php

namespace Mpietrucha\Support;

use Mpietrucha\Support\Filesystem\Extension;
use Mpietrucha\Support\Filesystem\Path;

abstract class ClassNamespace
{
    public static function delimiter(): string
    {
        return Str::backslash();
    }

    public static function join(string ...$elements): string
    {
        $delimiter = static::delimiter();

        $elements = Arr::map($elements, static function (string $element) use ($delimiter): string {
            return Str::trim($element, $delimiter);
        });

        return Arr::join($elements, $delimiter);
    }

    public static function canonicalize(string $namespace): string
    {
        return Str::start($namespace, static::delimiter());
    }

    public static function name(string $namespace): string
    {
        return class_basename($namespace);
    }

    public static function parent(string $namespace, ?int $level = null): string
    {
        $delimiter = static::delimiter();

        if (Str::doesntContain($namespace, $delimiter)) {
            return $namespace;
        }

        if ($level === 0) {
            return $namespace;
        }

        $namespace = Str::beforeLast($namespace, $delimiter);

        if ($level === null) {
            return $namespace;
        }

        if ($level <= 1) {
            return $namespace;
        }

        return static::parent($namespace, --$level);
    }

    public static function vendor(string $namespace): string
    {
        $level = PHP_INT_MAX;

        return static::parent($namespace, $level);
    }

    public static function toPath(string $namespace): string
    {
        return Str::replace(static::delimiter(), Path::delimiter(), $namespace);
    }

    public static function toFile(string $namespace): string
    {
        return Extension::set(static::toPath($namespace), 'php');
    }
}
