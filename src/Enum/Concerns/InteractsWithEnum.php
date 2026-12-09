<?php

namespace Mpietrucha\Support\Enum\Concerns;

use Illuminate\Support\Collection;
use Mpietrucha\Support\Enum;
use Mpietrucha\Support\Enum\Contracts\EnumInterface;
use Mpietrucha\Support\Exceptions\InvalidArgumentException;

/**
 * @phpstan-require-implements EnumInterface
 */
trait InteractsWithEnum
{
    public static function build(mixed $value): static
    {
        $enum = get_called_class();

        if ($value instanceof $enum) {
            return $value;
        }

        if (! is_string($value)) {
            InvalidArgumentException::throw('Enum `%s` cannot be built from value of type `%s`', $enum, get_debug_type($value));
        }

        /** @var static */
        return Enum::backed($enum)::from($value);
    }

    /**
     * @return Collection<int, static>
     */
    public static function collection(): Collection
    {
        /** @phpstan-ignore return.type */
        return static::cases() |> Collection::make(...);
    }

    public static function default(): static
    {
        return static::collection()->firstOrFail();
    }
}
