<?php

declare(strict_types=1);

namespace Mpietrucha\Support\Exceptions\Enums;

use Mpietrucha\Support\Enum\Concerns\InteractsWithEnum;
use Mpietrucha\Support\Enum\Contracts\EnumInterface;

enum ThrowableProperty: string implements EnumInterface
{
    use InteractsWithEnum;

    case File = 'file';

    case Line = 'line';

    case Trace = 'trace';

    case Message = 'message';
}
