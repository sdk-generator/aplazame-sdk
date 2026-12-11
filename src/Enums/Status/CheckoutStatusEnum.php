<?php

declare(strict_types=1);

namespace AplazameSDK\Enums\Status;

/**
 * Used by:
 * - CheckoutStatus.Status
 * - Notification.Status
 */
enum CheckoutStatusEnum: string
{
    case Ko = 'ko';
    case Ok = 'ok';
    case Pending = 'pending';
}
