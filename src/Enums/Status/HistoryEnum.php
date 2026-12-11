<?php

declare(strict_types=1);

namespace AplazameSDK\Enums\Status;

/**
 * Used by:
 * - HistoryItem.Status
 */
enum HistoryEnum: string
{
    case Cancelled = 'cancelled';
    case Complete = 'complete';
    case Pending = 'pending';
    case Processing = 'processing';
}
