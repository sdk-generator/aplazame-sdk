<?php
declare(strict_types=1);

namespace AplazameSDK\Enums;

enum ProductType: string
{
    case PayIn4 = 'pay_in_4';
    case PayLater = 'pay_later';
}
