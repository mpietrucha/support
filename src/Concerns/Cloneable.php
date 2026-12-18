<?php

namespace Mpietrucha\Support\Concerns;

trait Cloneable
{
    /**
     * @param  array<mixed>  $properties
     */
    public function clone(array $properties = []): static
    {
        return clone ($this, $properties);
    }
}
