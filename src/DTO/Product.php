<?php
declare(strict_types=1);

namespace AplazameSDK\DTO;

use \AplazameSDK\Enums\Type2;
use \SDKRuntime\Models\DTO;

final class Product extends DTO
{
    public Type2 $type;
}
