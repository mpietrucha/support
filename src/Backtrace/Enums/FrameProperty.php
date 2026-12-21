<?php

declare(strict_types=1);

namespace Mpietrucha\Support\Backtrace\Enums;

use Mpietrucha\Support\Enum\Concerns\InteractsWithEnum;
use Mpietrucha\Support\Enum\Contracts\EnumInterface;

enum FrameProperty: string implements EnumInterface
{
    use InteractsWithEnum;

    case File = 'file';

    case Line = 'line';

    case Type = 'type';

    case Args = 'args';

    case ClassName = 'class';

    case Object = 'object';

    case Function = 'function';

    public function defaultValue(): ?string
    {
        return match ($this) {
            self::Function => 'unknown-function',
            default => null
        };
    }
}
