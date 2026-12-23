<?php
declare(strict_types=1);

namespace AplazameSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Amount extends DTO
{
    #[Required]
    public int $amount;
}
