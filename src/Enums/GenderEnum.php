<?php

declare(strict_types=1);

namespace AplazameSDK\Enums;

/**
 * 0 not known, 1 male, 2 female, 3 not applicable
 *
 * Used by:
 * - Customer.Gender
 */
enum GenderEnum: int
{
    case Value0 = 0;
    case Value1 = 1;
    case Value2 = 2;
    case Value3 = 3;
}
