<?php

declare(strict_types=1);

namespace AplazameSDK\DTOs\Order;

final class Patch extends \SDKGenerator\Runtime\DTO
{
    /**
     * Partial order: any of the fields of an order
     */
    public \stdClass $order;
}
