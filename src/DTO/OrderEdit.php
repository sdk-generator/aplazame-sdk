<?php
declare(strict_types=1);

namespace AplazameSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderEdit extends DTO
{
    #[Required]
    public Order $order;
}
