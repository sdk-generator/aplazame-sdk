<?php
declare(strict_types=1);

namespace AplazameSDK\Enums;

enum CheckoutStatusStatus: string
{
    case Ko = 'ko';
    case Ok = 'ok';
    case Pending = 'pending';
}
