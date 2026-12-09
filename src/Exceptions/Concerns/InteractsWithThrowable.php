<?php

namespace Mpietrucha\Support\Exceptions\Concerns;

use Closure;
use Illuminate\Support\Collection;
use Mpietrucha\Support\Backtrace;
use Mpietrucha\Support\Backtrace\Frame;
use Mpietrucha\Support\Exceptions\ThrowableBuilder;
use Mpietrucha\Support\Instance;
use Mpietrucha\Support\Reflection\ReflectionThrowable;
use Throwable;

/**
 * @phpstan-require-implements Throwable
 */
trait InteractsWithThrowable
{
    /**
     * @param  Closure(ThrowableBuilder): void  $callback
     */
    public static function tap(Closure $callback): void
    {
        ThrowableBuilder::tap($callback);
    }

    public static function useCode(int $code): void
    {
        ThrowableBuilder::useCode($code);
    }

    public static function usePrevious(Throwable $throwable): void
    {
        ThrowableBuilder::usePrevious($throwable);
    }

    public static function build(?string $message = null, null|bool|float|int|string ...$arguments): static
    {
        $throwableBuilder = ThrowableBuilder::make();

        if ($message) {
            $throwableBuilder->setMessage($message, ...$arguments);
        }

        return get_called_class() |> $throwableBuilder->build(...);
    }

    public static function make(?string $message = null, null|bool|float|int|string ...$arguments): static
    {
        $backtrace = Backtrace::get(DEBUG_BACKTRACE_IGNORE_ARGS);

        $backtrace = $backtrace->pipeThrough([
            static fn (Collection $backtrace) => $backtrace->takeWhile(static function (Frame $frame): bool {
                $class = $frame->getClass();

                return $class === null || Instance::traits($class)->contains(__TRAIT__);
            }),
            static fn (Collection $backtrace): int => $backtrace->count() - 1,
        ]) |> $backtrace->skip(...) /** @phpstan-ignore argument.type */;

        $exception = static::build($message, ...$arguments);

        if ($backtrace->isEmpty()) {
            return $exception;
        }

        $reflectionThrowable = ReflectionThrowable::make($exception);

        /** @var Frame $frame */
        $frame = $backtrace->shift();

        $reflectionThrowable->getLineProperty()->setValue(
            $exception,
            $frame->getLine()
        );

        $reflectionThrowable->getFileProperty()->setValue(
            $exception,
            $frame->getFile()
        );

        $reflectionThrowable->getTraceProperty()->setValue(
            $exception,
            $backtrace->toArray()
        );

        return $exception;
    }

    public static function throw(?string $message = null, null|bool|float|int|string ...$arguments): never
    {
        throw static::make($message, ...$arguments);
    }
}
