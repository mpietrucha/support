<?php

declare(strict_types=1);

namespace Mpietrucha\Support\Filesystem;

use Mpietrucha\Support\Filesystem;

abstract class Cwd
{
    protected static ?string $cwd = null;

    public static function set(string $cwd): void
    {
        static::$cwd = $cwd;
    }

    public static function get(): string
    {
        if ($cwd = static::$cwd) {
            return $cwd;
        }

        $cwd = Filesystem::cwd();

        if (Path::build('composer.json', $cwd) |> Filesystem::unexists(...)) {
            $cwd = Path::directory($cwd);
        }

        return static::$cwd = $cwd;
    }
}
