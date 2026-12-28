<?php
declare(strict_types=1);

namespace AplazameSDK\Enums;

enum HistoryItemStatus: string
{
    case Cancelled = 'cancelled';
    case Complete = 'complete';
    case Pending = 'pending';
    case Processing = 'processing';
}
