<?php

namespace Mpietrucha\Support\Filesystem;

use Mpietrucha\Support\Filesystem;

abstract class Touch
{
    public static function file(string $path, ?string $directory = null): string
    {
        $file = static::build($path, $directory);

        Path::directory($file) |> static::directory(...);

        Filesystem::touch($file);

        return static::normalize($file);
    }

    public static function directory(string $path, ?string $directory = null): string
    {
        $directory = static::build($path, $directory);

        Filesystem::ensureDirectoryExists($directory);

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
