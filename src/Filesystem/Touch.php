<?php

namespace Mpietrucha\Support\Filesystem;

use Mpietrucha\Support\Filesystem;

abstract class Touch
{
    public static function path(string $path, ?string $directory = null): string
    {
        $path = static::build($path, $directory);

        Path::directory($path) |> static::directory(...);

        return static::normalize($path);
    }

    public static function file(string $path, ?string $directory = null): string
    {
        Filesystem::touch($file = static::path($path, $directory));

        return $file;
    }

    public static function directory(string $path, ?string $directory = null): string
    {
        Filesystem::ensureDirectoryExists($directory = static::build($path, $directory));

        return static::normalize($directory);
    }

    protected static function normalize(string $path): string
    {
        return Path::get($path);
    }

    protected static function build(string $path, ?string $directory = null): string
    {
        return Path::build($path, $directory);
    }
}
