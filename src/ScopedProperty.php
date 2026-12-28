<?php

declare(strict_types=1);

namespace Mpietrucha\Support;

/**
 * @phpstan-type ScopedProperies array<string, mixed>
 */
abstract class ScopedProperty
{
    /**
     * @var ScopedProperies
     */
    protected static array $properties = [];

    public static function flush(): void
    {
        static::$properties = [];
    }

    /**
     * @return ScopedProperies
     */
    public static function getProperties(): array
    {
        return static::$properties;
    }

    /**
     * @param  object|class-string  $source
     */
    public static function getIdentifier(object|string $source, string $property, string $algorithm = 'md5'): string
    {
        $namespace = Instance::namespace($source);

        $id = is_string($source) ? null : spl_object_id($source);

        return hash($algorithm, $namespace . $id . $property);
    }

    public static function get(object $source, string $property): mixed
    {
        $properties = static::getProperties();

        $identifier = static::getIdentifier($source, $property);

        return Arr::get($properties, $identifier);
    }

    public static function set(object $source, string $property, mixed $value): void
    {
        $identifier = static::getIdentifier($source, $property);

        static::$properties[$identifier] = $value;
    }
}
