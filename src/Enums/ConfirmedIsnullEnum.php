<?php

declare(strict_types=1);

namespace AplazameSDK\Enums;

/**
 * Used by:
 * - Orders.Get.Query.Confirmed-isnull
 */
enum ConfirmedIsnullEnum: string
{
    case No = 'no';
    case Yes = 'yes';
}
