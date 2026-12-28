<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \AplazameSDK\Enums\ProductType;
use \SDKRuntime\Models\DTO;

final class Product extends DTO
{
    public ProductType $type;
}
