<?php
declare(strict_types=1);

namespace AplazameSDK\Enums;

enum ShippingMethod: string
{
    case PickupPoint = 'pickup_point';
    case PickupStore = 'pickup_store';
    case Postal = 'postal';
}
