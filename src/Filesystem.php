<?php

namespace Mpietrucha\Support;

use Composer\Autoload\ClassLoader;
use Illuminate\Filesystem\Filesystem as IlluminateFilesystem;
use Mpietrucha\Support\Exceptions\RuntimeException;
use Mpietrucha\Support\Filesystem\Path;
use Mpietrucha\Support\Forward\Concerns\Forwardable;
use Symfony\Component\Process\Process;

/**
 * @mixin IlluminateFilesystem
 *
 * @phpstan-import-type StubReplacements from StubRenderer
 */
abstract class Filesystem
{
    use Forwardable;

    protected static ?IlluminateFilesystem $adapter = null;

    /**
     * @param  array<mixed>  $arguments
     */
    public static function __callStatic(string $method, array $arguments): mixed
    {
        $adapter = static::adapter();

        return static::forward($adapter)->eval($method, $arguments);
    }

    public static function adapter(): IlluminateFilesystem
    {
        return static::$adapter ??= new IlluminateFilesystem;
    }

    final public static function unexists(string $path): bool
    {
        return static::adapter()->missing($path);
    }

    public static function ensureDirectoryExists(string $path, int $mode = 0755, bool $recursive = true): void
    {
        $adapter = static::adapter();

        if ($adapter->isDirectory($path)) {
            return;
        }

        if ($adapter->makeDirectory($path, $mode, $recursive, true)) {
            return;
        }

        /** @phpstan-ignore if.alwaysFalse */
        if ($adapter->isDirectory($path)) {
            return;
        }

        RuntimeException::throw('Unable to create directory `%s`', $path);
    }

    public static function cwd(): string
    {
        return getcwd() ?: RuntimeException::throw('Unable to determine the current working directory');
    }

    public static function touch(string $path, ?int $modified = null, ?int $accessed = null): bool
    {
        return @touch($path, $modified, $accessed);
    }

    public static function executable(string $path): bool
    {
        return is_executable($path);
    }

    public static function snapshot(string $path, string $algorithm = 'md5'): ?string
    {
        if (self::unexists($path)) {
            return null;
        }

        $command = sprintf('fd --type f --type d --type l --full-path %s | sort | b3sum', $path);

        $process = Process::fromShellCommandline($command);

        $process->run();

        if (! $process->isSuccessful()) {
            return null;
        }

        return hash($algorithm, $process->getOutput());
    }

    /**
     * @return null|class-string
     */
    public static function namespace(string $path): ?string
    {
        $path = Path::get($path);

        /** @var null|class-string */
        return Arr::map(
            ClassLoader::getRegisteredLoaders(),
            static fn (ClassLoader $classLoader): ?string => array_find_key(
                $classLoader->getClassMap(),
                static fn (string $file): bool => Path::canonicalize($file) === $path
            )
        ) |> Arr::whereNotNull(...) |> Arr::first(...);
    }

    /**
     * @param  StubReplacements  $replacements
     */
    public static function stub(string $path, array $replacements, ?string $prefix = null, ?string $suffix = null): string
    {
        return StubRenderer::renderFile($path, $replacements, $prefix, $suffix);
    }
}
