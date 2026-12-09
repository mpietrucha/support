<?php

declare(strict_types=1);

namespace Mpietrucha\Support\Exceptions;

use Mpietrucha\Support\Exceptions\Concerns\InteractsWithThrowable;

class OverflowException extends \OverflowException
{
    use InteractsWithThrowable;
}
