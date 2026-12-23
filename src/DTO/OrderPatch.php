<?php
declare(strict_types=1);

namespace AplazameSDK\DTO;

use \AplazameSDK\Collections\ValueMap;
use \SDKRuntime\Models\DTO;

final class OrderPatch extends DTO
{
    public ValueMap $order;
}
