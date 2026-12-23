<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \AplazameSDK\Enums\Status2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ConfirmationResponse extends DTO
{
    public string $order_id;

    #[Required]
    public Status2 $status;
}
