<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs\OfflineCheckoutRequest;

use \SDKRuntime\Models\DTO;

final class Merchant extends DTO
{
    public string $ipn_url;
}
