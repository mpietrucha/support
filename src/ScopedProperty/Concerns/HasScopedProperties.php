<?php

declare(strict_types=1);

namespace Mpietrucha\Support\ScopedProperty\Concerns;

use Mpietrucha\Support\ScopedProperty;

trait HasScopedProperties
{
    protected static function getScopedProperty(object $source, string $property): mixed
    {
        $property = static::getScopedPropertyIdentifier($property);

        return ScopedProperty::get($source, $property);
    }

    protected static function setScopedProperty(object $source, string $property, mixed $value): void
    {
        $property = static::getScopedPropertyIdentifier($property);

        ScopedProperty::set($source, $property, $value);
    }

    protected static function getScopedPropertyIdentifier(string $property): string
    {
        $source = get_called_class();

        return ScopedProperty::getIdentifier($source, $property);
    }
}
