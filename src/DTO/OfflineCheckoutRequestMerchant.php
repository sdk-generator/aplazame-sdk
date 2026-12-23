<?php
declare(strict_types=1);

namespace AplazameSDK\DTO;

use \SDKRuntime\Models\DTO;

final class OfflineCheckoutRequestMerchant extends DTO
{
    public string $ipn_url;
}
