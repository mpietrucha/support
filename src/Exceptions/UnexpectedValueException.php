<?php

declare(strict_types=1);

namespace Mpietrucha\Support\Exceptions;

use Mpietrucha\Support\Exceptions\Concerns\InteractsWithThrowable;

class UnexpectedValueException extends \UnexpectedValueException
{
    use InteractsWithThrowable;
}
