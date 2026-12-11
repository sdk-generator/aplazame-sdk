<?php

declare(strict_types=1);

namespace AplazameSDK\Enums\Type;

/**
 * Used by:
 * - Product.Type
 */
enum ProductEnum: string
{
    case PayIn4 = 'pay_in_4';
    case PayLater = 'pay_later';
}
