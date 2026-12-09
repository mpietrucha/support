<?php

namespace Mpietrucha\Support;

use Mpietrucha\Support\Concerns\Makeable;
use Mpietrucha\Support\Exceptions\BadMethodCallException;
use Mpietrucha\Support\Exceptions\InvalidArgumentException;
use Throwable;

/**
 * @phpstan-type ForwardTarget object|class-string
 * @phpstan-type ForwardSource class-string
 * @phpstan-type ForwardArguments iterable<mixed>
 */
class Forward
{
    use Makeable;

    protected ?object $decorator = null;

    /**
     * @param  ForwardTarget  $target
     * @param  ForwardSource  $source
     */
    public function __construct(public readonly object|string $target, public readonly string $source)
    {
    }

    public function decorate(object $decorator): static
    {
        $this->decorator = $decorator;

        return $this;
    }

    public function get(string $method, mixed ...$arguments): mixed
    {
        return $this->eval($method, $arguments);
    }

    /**
     * @param  ForwardArguments  $arguments
     */
    public function eval(string $method, iterable $arguments): mixed
    {
        $namespace = Instance::namespace($target = $this->target);

        if ($namespace === null) {
            /** @var string $target */
            InvalidArgumentException::throw('Invalid forward target `%s`', $target);
        }

        try {
            $result = match (true) {
                is_string($target) => $target::$method(...$arguments),
                is_object($target) => $target->$method(...$arguments),
            };
        } catch (Throwable $throwable) {
            $message = $throwable->getMessage();

            $patterns = [
                sprintf('*Method %s::%s does not exist*', $namespace, $method),
                sprintf('*Call to undefined method %s::%s*', $namespace, $method),
            ];

            if (Str::is($patterns, $message)) {
                BadMethodCallException::throw('Call to undefined method %s::%s()', $this->source, $method);
            }

            throw $throwable;
        }

        if (! $decorator = $this->decorator) {
            return $result;
        }

        return $result === $target ? $decorator : $result;
    }
}
