<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Merchant extends DTO
{
    public bool $close_on_success;

    public string $dismiss_url;

    #[Required]
    public string $error_url;

    public string $ko_url;

    #[Required]
    public string $notification_url;

    #[Required]
    public string $pending_url;

    #[Required]
    public string $success_url;

    #[Range(min: 1, max: 120)]
    public int $timeout_checkout;

    #[Range(min: 0, max: 2880)]
    public int $timeout_extra;
}
