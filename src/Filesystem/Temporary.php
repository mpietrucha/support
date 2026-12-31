<?php

namespace Mpietrucha\Support\Filesystem;

use Mpietrucha\Support\ClassNamespace;
use Mpietrucha\Support\Filesystem;
use Mpietrucha\Support\Str;

abstract class Temporary
{
    protected static ?string $rootDirectory = null;

    protected static ?string $bucketName = null;

    protected static ?string $bucket = null;

    public static function setRootDirectory(string $rootDirectory): void
    {
        static::$rootDirectory = $rootDirectory;
    }

    public static function setBucketName(string $bucketName): void
    {
        static::$bucketName = $bucketName;
    }

    public static function getRootDirectory(): string
    {
        if ($rootDirectory = static::$rootDirectory) {
            return $rootDirectory;
        }

        return static::$rootDirectory = sys_get_temp_dir();
    }

    public static function getBucketName(): string
    {
        if ($bucketName = static::$bucketName) {
            return $bucketName;
        }

        $vendor = get_called_class() |> ClassNamespace::vendor(...) |> Str::kebab(...);

        $signature = md5($vendor);

        return static::$bucketName = sprintf('%s-%s', $vendor, $signature);
    }

    public static function getBucket(): string
    {
        if ($bucket = static::$bucket) {
            return $bucket;
        }

        $rootDirectory = static::getRootDirectory();

        $bucketName = static::getBucketName();

        return static::$bucket = Path::build($bucketName, $rootDirectory);
    }

    public static function flush(): void
    {
        static::$bucket = null;
        static::$bucketName = null;
        static::$rootDirectory = null;
    }

    public static function purge(): void
    {
        static::getBucket() |> Filesystem::deleteDirectory(...);
    }

    public static function path(?string $name = null, ?string $directory = null): string
    {
        while (true) {
            $pathCandidate = static::buildPathCandidate($name, $directory);

            if (is_string($name)) {
                return Touch::path($pathCandidate);
            }

            if (Filesystem::unexists($pathCandidate)) {
                return Touch::path($pathCandidate);
            }
        }
    }

    public static function file(?string $name = null, ?string $directory = null): string
    {
        $path = static::path($name, $directory);

        return Touch::file($path);
    }

    public static function directory(?string $name = null, ?string $directory = null): string
    {
        $path = static::path($name, $directory);

        return Touch::directory($path);
    }

    protected static function buildPathCandidate(?string $name = null, ?string $directory = null): string
    {
        $candidate = Path::join((string) $directory, $name ?? Str::random(32));

        $bucket = static::getBucket();

        return Path::build($candidate, $bucket);
    }
}
