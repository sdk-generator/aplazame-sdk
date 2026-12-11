<?php

declare(strict_types=1);

namespace AplazameSDK\Enums\Type;

/**
 * g guest, n new, e existing
 *
 * Used by:
 * - Customer.Type
 */
enum CustomerEnum: string
{
    case E = 'e';
    case G = 'g';
    case N = 'n';
}
