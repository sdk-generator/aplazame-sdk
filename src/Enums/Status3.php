<?php
declare(strict_types=1);

namespace AplazameSDK\Enums;

enum Status3: string
{
    case Cancelled = 'cancelled';
    case Complete = 'complete';
    case Pending = 'pending';
    case Processing = 'processing';
}
